/**
 * OMUTASS — Client API JavaScript
 * Centralise toutes les communications avec le backend PHP
 * Version 1.0.0
 */

class ApiClient {
  /**
   * @param {string} baseUrl - URL de base de l'API (sans slash final)
   */
  constructor(baseUrl = '/api') {
    this.baseUrl = baseUrl;
    this._pendingRequests = 0;
  }

  /* ============================================================
     MÉTHODES HTTP PUBLIQUES
     ============================================================ */

  /**
   * Requête GET avec paramètres optionnels
   * @param {string} endpoint - Ex: '/organisations'
   * @param {object} params  - Query params → { page: 1, per_page: 20 }
   */
  async get(endpoint, params = {}) {
    const qs = this._buildQueryString(params);
    const url = `${this.baseUrl}${endpoint}${qs}`;
    return this._request('GET', url);
  }

  /**
   * Requête POST (JSON)
   * @param {string} endpoint
   * @param {object} data - Corps de la requête
   */
  async post(endpoint, data = {}) {
    return this._request('POST', `${this.baseUrl}${endpoint}`, data);
  }

  /**
   * Requête PUT (JSON)
   * @param {string} endpoint
   * @param {object} data
   */
  async put(endpoint, data = {}) {
    return this._request('PUT', `${this.baseUrl}${endpoint}`, data);
  }

  /**
   * Requête DELETE
   * @param {string} endpoint
   */
  async delete(endpoint) {
    return this._request('DELETE', `${this.baseUrl}${endpoint}`);
  }

  /**
   * Upload de fichier (multipart/form-data)
   * @param {string} endpoint
   * @param {FormData} formData - Instance de FormData
   */
  async upload(endpoint, formData) {
    this._showLoader();
    try {
      const resp = await fetch(`${this.baseUrl}${endpoint}`, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          // Ne PAS définir Content-Type → le navigateur le fait automatiquement avec boundary
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
      });
      return await this._handleResponse(resp);
    } catch (err) {
      this._handleNetworkError(err);
      throw err;
    } finally {
      this._hideLoader();
    }
  }

  /* ============================================================
     MÉTHODE INTERNE : EXÉCUTION DES REQUÊTES
     ============================================================ */

  /**
   * @private
   */
  async _request(method, url, data = null) {
    this._showLoader();
    try {
      const options = {
        method,
        credentials: 'same-origin',
        headers: this._getHeaders()
      };

      if (data !== null && ['POST', 'PUT', 'PATCH'].includes(method)) {
        options.body = JSON.stringify(data);
      }

      const resp = await fetch(url, options);
      return await this._handleResponse(resp);

    } catch (err) {
      this._handleNetworkError(err);
      throw err;
    } finally {
      this._hideLoader();
    }
  }

  /**
   * Traitement de la réponse HTTP
   * @private
   */
  async _handleResponse(response) {
    // Interception 401 → redirection vers login
    if (response.status === 401) {
      const currentPage = window.location.pathname;
      const isLoginPage  = currentPage === '/' || currentPage.endsWith('index.html');
      if (!isLoginPage) {
        sessionStorage.removeItem('omutass_user');
        sessionStorage.removeItem('omutass_menus');
        window.location.href = '/index.html?session=expired';
      }
      throw { status: 401, message: 'Non authentifié' };
    }

    // Interception 403 → accès refusé
    if (response.status === 403) {
      if (typeof showToast === 'function') {
        showToast('Accès refusé. Vous n\'avez pas les droits nécessaires.', 'error');
      }
      throw { status: 403, message: 'Accès refusé' };
    }

    // Essayer de parser en JSON
    let body;
    const contentType = response.headers.get('Content-Type') || '';
    if (contentType.includes('application/json')) {
      body = await response.json();
    } else {
      body = { success: response.ok, data: await response.text() };
    }

    // Erreurs HTTP génériques (4xx, 5xx)
    if (!response.ok) {
      const msg = body?.message || body?.error || `Erreur ${response.status}`;
      if (typeof showToast === 'function') {
        showToast(msg, 'error');
      }
      throw { status: response.status, message: msg, data: body };
    }

    return body;
  }

  /**
   * Erreur réseau (pas de connexion, timeout, etc.)
   * @private
   */
  _handleNetworkError(err) {
    if (err?.status) return; // Déjà géré
    const msg = 'Impossible de contacter le serveur. Vérifiez votre connexion.';
    if (typeof showToast === 'function') {
      showToast(msg, 'error');
    }
    console.error('[ApiClient] Erreur réseau :', err);
  }

  /**
   * Construit les en-têtes HTTP standard
   * @private
   */
  _getHeaders() {
    const headers = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    };

    // Ajouter le token CSRF si présent (meta tag PHP peut l'injecter)
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfMeta) {
      headers['X-CSRF-Token'] = csrfMeta.getAttribute('content');
    }

    return headers;
  }

  /**
   * Convertit un objet en query string
   * @private
   */
  _buildQueryString(params) {
    const filtered = Object.fromEntries(
      Object.entries(params).filter(([, v]) => v !== null && v !== undefined && v !== '')
    );
    const qs = new URLSearchParams(filtered).toString();
    return qs ? `?${qs}` : '';
  }

  /* ============================================================
     GESTION DU SPINNER GLOBAL
     ============================================================ */

  /** @private */
  _showLoader() {
    this._pendingRequests++;
    const loader = document.getElementById('pageLoader');
    if (loader) loader.classList.add('visible');
  }

  /** @private */
  _hideLoader() {
    this._pendingRequests = Math.max(0, this._pendingRequests - 1);
    if (this._pendingRequests === 0) {
      const loader = document.getElementById('pageLoader');
      if (loader) loader.classList.remove('visible');
    }
  }
}

/* ============================================================
   INSTANCE GLOBALE
   ============================================================ */
const api = new ApiClient('/api');

/* ============================================================
   LOADER HTML INJECTÉ AUTOMATIQUEMENT
   ============================================================ */
(function injectLoader() {
  if (document.getElementById('pageLoader')) return;
  const loader = document.createElement('div');
  loader.id = 'pageLoader';
  loader.className = 'page-loader';
  loader.innerHTML = `
    <div class="spinner spinner-lg"></div>
    <p>Chargement...</p>
  `;
  // Injecter après chargement du DOM
  if (document.body) {
    document.body.appendChild(loader);
  } else {
    document.addEventListener('DOMContentLoaded', () => {
      document.body.appendChild(loader);
    });
  }
})();
