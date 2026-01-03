/**
 * OpControl - Core Application Logic
 */

const App = {
    user: null,
    isOnline: navigator.onLine,

    init() {
        this.checkSession();
        this.initEventListeners();
        this.updateOnlineStatus();
    },

    async checkSession() {
        // Simple session ping or check localStorage
        const userData = localStorage.getItem('op_user');
        if (userData) {
            this.user = JSON.parse(userData);
            if (window.location.pathname.includes('login.php') || window.location.pathname.endsWith('opcontrol/')) {
                // Already logged in, redirect away from login if on root/login
                // dashboard logic handled in the page script
            }
        }
    },

    async apiCall(endpoint, method = 'GET', data = null) {
        const options = {
            method,
            headers: {
                'Content-Type': 'application/json'
            }
        };

        if (data) options.body = JSON.stringify(data);

        try {
            const response = await fetch(endpoint, options);
            const result = await response.json();

            if (!response.ok) {
                if (response.status === 401) {
                    this.logout();
                }
                throw new Error(result.error || 'API Error');
            }

            return result;
        } catch (error) {
            if (!navigator.onLine) {
                this.queueOfflineAction(endpoint, method, data);
                return { success: true, offline: true };
            }
            throw error;
        }
    },

    queueOfflineAction(endpoint, method, data) {
        let queue = JSON.parse(localStorage.getItem('op_sync_queue') || '[]');
        queue.push({ endpoint, method, data, timestamp: Date.now() });
        localStorage.setItem('op_sync_queue', JSON.stringify(queue));
        this.showAlert('Action saved offline. Will sync when online.', 'warning');
    },

    async syncOfflineActions() {
        const queue = JSON.parse(localStorage.getItem('op_sync_queue') || '[]');
        if (queue.length === 0) return;

        console.log('Syncing offline actions...');
        for (const action of queue) {
            try {
                await fetch(action.endpoint, {
                    method: action.method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(action.data)
                });
            } catch (e) {
                console.error('Failed to sync action', action);
                return; // Stop and wait for better connection
            }
        }

        localStorage.removeItem('op_sync_queue');
        this.showAlert('Offline actions synced successfully!', 'success');
    },

    updateOnlineStatus() {
        this.isOnline = navigator.onLine;
        const statusEl = document.getElementById('online-status');
        if (statusEl) {
            statusEl.className = this.isOnline ? 'status-indicator status-online' : 'status-indicator status-offline';
            statusEl.textContent = this.isOnline ? 'Online' : 'Offline';
        }

        if (this.isOnline) {
            this.syncOfflineActions();
        }
    },

    initEventListeners() {
        window.addEventListener('online', () => this.updateOnlineStatus());
        window.addEventListener('offline', () => this.updateOnlineStatus());
    },

    logout() {
        localStorage.removeItem('op_user');
        window.location.href = 'login.php';
    },

    showAlert(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert-toast alert-${type} animate-fade-in`;
        toast.style.cssText = `
            position: fixed; top: 20px; right: 20px; z-index: 9999;
            padding: 15px 25px; border-radius: 12px; color: white;
            background: ${type === 'danger' ? '#ef4444' : (type === 'warning' ? '#f59e0b' : '#6366f1')};
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.3); font-weight: 600;
        `;
        toast.innerHTML = `
            <div style="display: flex; align-items: center; gap: 10px;">
                <span>${type === 'danger' ? '❌' : (type === 'warning' ? '⚠️' : '🔔')}</span>
                <span>${message}</span>
            </div>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    },

    showModal(id) {
        document.getElementById(id).style.display = 'flex';
    },

    hideModal(id) {
        document.getElementById(id).style.display = 'none';
    }
};

document.addEventListener('DOMContentLoaded', () => App.init());
