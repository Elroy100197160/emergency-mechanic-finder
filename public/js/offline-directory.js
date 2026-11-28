
// ================================================
// MechanicFinder - Offline Emergency Mechanic Directory
// ================================================

const API_URL = '/offline-directory/data';

const DATABASE_NAME = 'MechanicFinderOfflineDB';
const DATABASE_VERSION = 1;
const STORE_NAME = 'directory';

let mechanics = [];
let selectedDistrict = null;

// ================================================
// IndexedDB - Local Offline Storage
// ================================================

function openDatabase() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(DATABASE_NAME, DATABASE_VERSION);

        request.onupgradeneeded = function (event) {
            const database = event.target.result;

            if (!database.objectStoreNames.contains(STORE_NAME)) {
                database.createObjectStore(STORE_NAME, {
                    keyPath: 'id'
                });
            }
        };

        request.onsuccess = function () {
            resolve(request.result);
        };

        request.onerror = function () {
            reject(request.error);
        };
    });
}

async function saveDirectory(data) {
    const database = await openDatabase();

    return new Promise((resolve, reject) => {
        const transaction = database.transaction(
            STORE_NAME,
            'readwrite'
        );

        const store = transaction.objectStore(STORE_NAME);

        store.put({
            id: 'all',
            mechanics: data.mechanics,
            districts: data.districts,
            downloadedAt: data.downloaded_at
        });

        transaction.oncomplete = function () {
            database.close();
            resolve(true);
        };

        transaction.onerror = function () {
            database.close();
            reject(transaction.error);
        };
    });
}

async function getSavedDirectory() {
    const database = await openDatabase();

    return new Promise((resolve, reject) => {
        const transaction = database.transaction(
            STORE_NAME,
            'readonly'
        );

        const store = transaction.objectStore(STORE_NAME);
        const request = store.get('all');

        request.onsuccess = function () {
            database.close();
            resolve(request.result || null);
        };

        request.onerror = function () {
            database.close();
            reject(request.error);
        };
    });
}

// ================================================
// Connection Status
// ================================================

function updateConnectionStatus() {
    const status = document.getElementById('connectionStatus');
    const text = document.getElementById('connectionText');

    if (!status || !text) return;

    if (navigator.onLine) {
        status.classList.remove('offline');
        text.textContent = 'Internet connection detected';
    } else {
        status.classList.add('offline');
        text.textContent = 'Offline mode';
    }
}

window.addEventListener('online', updateConnectionStatus);
window.addEventListener('offline', updateConnectionStatus);

// ================================================
// Download Status
// ================================================

function updateDownloadStatus(message) {
    const element = document.getElementById('downloadStatus');

    if (element) {
        element.textContent = message;
    }
}

// ================================================
// Safe HTML Formatting
// ================================================

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (character) {
        const replacements = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };

        return replacements[character];
    });
}

function formatList(value) {
    if (!value) return 'Not specified';

    if (Array.isArray(value)) {
        return value.join(', ');
    }

    if (typeof value === 'string') {
        try {
            const parsed = JSON.parse(value);

            if (Array.isArray(parsed)) {
                return parsed.join(', ');
            }
        } catch (error) {
            // Keep ordinary text if it is not JSON.
        }

        return value;
    }

    return String(value);
}

function formatDate(value) {
    if (!value) return 'Not available';

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return 'Not available';
    }

    return date.toLocaleDateString();
}

// ================================================
// District Counts
// ================================================

function updateDistrictCounts() {
    const cards = document.querySelectorAll('.district-card');

    cards.forEach(card => {
        const district = card.dataset.district.toLowerCase();

        const count = mechanics.filter(mechanic =>
            String(mechanic.district || '').trim().toLowerCase() === district
        ).length;

        const countElement = card.querySelector('.district-count');

        if (countElement) {
            countElement.textContent =
                `${count} ${count === 1 ? 'Mechanic' : 'Mechanics'}`;
        }
    });
}

// ================================================
// Display Mechanics
// ================================================

function displayMechanics() {
    const list = document.getElementById('mechanicList');
    const title = document.getElementById('resultsTitle');
    const subtitle = document.getElementById('resultsSubtitle');
    const searchInput = document.getElementById('mechanicSearch');

    if (!list) return;

    const searchTerm = searchInput
        ? searchInput.value.trim().toLowerCase()
        : '';

    const filtered = mechanics.filter(mechanic => {
        const districtMatches = !selectedDistrict ||
            String(mechanic.district || '').trim().toLowerCase() ===
            selectedDistrict.toLowerCase();

        const searchableText = [
            mechanic.name,
            mechanic.business_name,
            mechanic.district,
            mechanic.address,
            formatList(mechanic.services),
            formatList(mechanic.vehicle_types)
        ].join(' ').toLowerCase();

        const searchMatches = !searchTerm ||
            searchableText.includes(searchTerm);

        return districtMatches && searchMatches;
    });

    if (title) {
        title.textContent = selectedDistrict
            ? `${selectedDistrict} Mechanics`
            : 'Mechanic Directory';
    }

    if (subtitle) {
        subtitle.textContent =
            `${filtered.length} registered ${filtered.length === 1 ? 'mechanic' : 'mechanics'} found`;
    }

    if (filtered.length === 0) {
        list.innerHTML = `
            <div class="empty-state">
                <strong>No Mechanics Found</strong>
                Try another district or change your search.
            </div>
        `;

        return;
    }

    list.innerHTML = filtered.map(mechanic => {
        const phone = String(mechanic.phone || '').trim();

        const phoneLink = phone
            ? `<a class="call-button" href="tel:${escapeHTML(phone)}">📞 CALL NOW</a>`
            : `<div class="empty-state">Phone number not available</div>`;

        const availability = mechanic.is_available
            ? 'Last recorded: Available'
            : 'Last recorded: Unavailable';

        return `
            <article class="mechanic-card">
                <div class="mechanic-top">
                    <div>
                        <h3>${escapeHTML(mechanic.name)}</h3>

                        <div class="business-name">
                            ${escapeHTML(mechanic.business_name || 'Independent Mechanic')}
                        </div>
                    </div>

                    <span class="saved-label">SAVED DETAILS</span>
                </div>

                <div class="mechanic-details">

                    <div class="detail-line">
                        📍 <span><strong>District:</strong>
                        ${escapeHTML(mechanic.district || 'Not specified')}</span>
                    </div>

                    <div class="detail-line">
                        🏠 <span><strong>Address:</strong>
                        ${escapeHTML(mechanic.address || 'Not specified')}</span>
                    </div>

                    <div class="detail-line">
                        📞 <span><strong>Phone:</strong>
                        ${escapeHTML(phone || 'Not available')}</span>
                    </div>

                    <div class="detail-line">
                        🚗 <span><strong>Vehicles:</strong>
                        ${escapeHTML(formatList(mechanic.vehicle_types))}</span>
                    </div>

                    <div class="detail-line">
                        🔧 <span><strong>Services:</strong>
                        ${escapeHTML(formatList(mechanic.services))}</span>
                    </div>

                    <div class="detail-line">
                        ℹ️ <span><strong>${availability}</strong></span>
                    </div>

                    <div class="detail-line">
                        📅 <span><strong>Last Updated:</strong>
                        ${escapeHTML(formatDate(mechanic.updated_at))}</span>
                    </div>

                </div>

                ${phoneLink}
            </article>
        `;
    }).join('');
}

// ================================================
// District Selection
// ================================================

window.selectDistrict = function (district, button) {
    selectedDistrict = district;

    document.querySelectorAll('.district-card').forEach(card => {
        card.classList.remove('active');
    });

    if (button) {
        button.classList.add('active');
    }

    displayMechanics();
};

// ================================================
// Download Directory
// ================================================

async function downloadDirectory() {
    const button = document.getElementById('downloadButton');

    if (!button) return;

    if (!navigator.onLine) {
        updateDownloadStatus(
            'Internet is unavailable. You can use previously saved information.'
        );

        return;
    }

    button.disabled = true;
    button.textContent = 'Downloading...';

    try {
        const response = await fetch(API_URL, {
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Could not download directory data.');
        }

        const data = await response.json();

        if (!data.success || !Array.isArray(data.mechanics)) {
            throw new Error('The directory data is invalid.');
        }

        await saveDirectory(data);

        mechanics = data.mechanics;

        updateDistrictCounts();
        displayMechanics();

        updateDownloadStatus(
            `Successfully saved ${mechanics.length} mechanics on this device.`
        );

    } catch (error) {
        console.error('Directory download error:', error);

        updateDownloadStatus(
            'Download failed. Please check your internet connection and try again.'
        );

    } finally {
        button.disabled = false;
        button.textContent = '⬇ Download Directory';
    }
}

// ================================================
// Load Directory
// ================================================

async function loadDirectory() {
    updateConnectionStatus();

    try {
        if (navigator.onLine) {
            const response = await fetch(API_URL, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Unable to load directory.');
            }

            const data = await response.json();

            mechanics = data.mechanics || [];

            updateDistrictCounts();
            displayMechanics();

            return;
        }

    } catch (error) {
        console.warn(
            'Online directory unavailable. Checking saved data.'
        );
    }

    try {
        const saved = await getSavedDirectory();

        if (saved && Array.isArray(saved.mechanics)) {
            mechanics = saved.mechanics;

            updateDistrictCounts();
            displayMechanics();

            updateDownloadStatus(
                `Using saved directory: ${mechanics.length} mechanics. Last downloaded ${formatDate(saved.downloadedAt)}.`
            );

            return;
        }

    } catch (error) {
        console.error('Could not read saved directory:', error);
    }

    const list = document.getElementById('mechanicList');

    if (list) {
        list.innerHTML = `
            <div class="empty-state">
                <strong>No Offline Directory Found</strong>
                Connect to the internet and download the directory first.
            </div>
        `;
    }

    updateDownloadStatus(
        'No saved directory is available on this device yet.'
    );
}

// ================================================
// Register Service Worker
// ================================================

function registerOfflineServiceWorker() {
    if (!('serviceWorker' in navigator)) {
        console.warn('Service Workers are not supported by this browser.');
        return;
    }

    navigator.serviceWorker.register('/service-worker.js')
        .then(function (registration) {
            console.log(
                'MechanicFinder Service Worker registered successfully.',
                registration
            );
        })
        .catch(function (error) {
            console.error(
                'Service Worker registration failed:',
                error
            );
        });
}

// ================================================
// Page Initialization
// ================================================

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('mechanicSearch');
    const downloadButton = document.getElementById('downloadButton');

    if (searchInput) {
        searchInput.addEventListener('input', displayMechanics);
    }

    if (downloadButton) {
        downloadButton.addEventListener('click', downloadDirectory);
    }

    registerOfflineServiceWorker();

    loadDirectory();
});
