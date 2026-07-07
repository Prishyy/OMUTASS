/**
 * OMUTASS — Gestion de l'authentification
 * Vérifie la session, fournit l'utilisateur courant et les permissions
 * Version 1.0.0
 */

/* ============================================================
   CLÉS SESSIONSTORAGE
   ============================================================ */
const AUTH_KEYS = {
  USER:        'omutass_user',
  MENUS:       'omutass_menus',
  PERMISSIONS: 'omutass_permissions',
  TOKEN:       'omutass_token',
};

/* ============================================================
   1. VÉRIFICATION DE SESSION
   ============================================================ */

/**
 * Vérifie si l'utilisateur est connecté via l'API.
 * Redirige vers la page de login si la session est expirée.
 * À appeler en début de chaque page protégée.
 *
 * @returns {Promise<object>} - Données de l'utilisateur connecté
 */
async function checkAuth() {
  try {
    const resp = await api.get('/auth/me');

    if (!resp || !resp.success || !resp.data) {
      _redirectToLogin('session_invalid');
      return null;
    }

    // Mettre à jour le stockage avec les données fraîches
    const { utilisateur, menus, permissions } = resp.data;
    _storeUser(utilisateur, menus, permissions);

    return utilisateur;

  } catch (err) {
    // api.js gère déjà la redirection sur 401
    if (err?.status !== 401) {
      console.error('[checkAuth] Erreur :', err);
      _redirectToLogin('error');
    }
    return null;
  }
}

/* ============================================================
   2. ACCÈS AUX DONNÉES UTILISATEUR
   ============================================================ */

/**
 * Retourne l'utilisateur connecté depuis sessionStorage
 * @returns {object|null}
 */
function getUser() {
  try {
    const data = sessionStorage.getItem(AUTH_KEYS.USER);
    return data ? JSON.parse(data) : null;
  } catch {
    return null;
  }
}

/**
 * Retourne le code de l'organisation de l'utilisateur (si représentant)
 * @returns {string|null}
 */
function getUserOrgCode() {
  const user = getUser();
  return user?.code_organisation || user?.organisation_code || null;
}

/**
 * Retourne le profil/rôle de l'utilisateur
 * @returns {string|null}
 */
function getUserRole() {
  const user = getUser();
  return user?.profil || user?.role || null;
}

/**
 * Vérifie si l'utilisateur est un administrateur plateforme
 * @returns {boolean}
 */
function isAdmin() {
  const role = getUserRole();
  return role === 'admin_plateforme' || role === 'admin' || role === 'ADMIN';
}

/**
 * Vérifie si l'utilisateur est un représentant d'organisation
 * @returns {boolean}
 */
function isRepresentant() {
  const role = getUserRole();
  return role === 'representant' || role === 'REPRESENTANT';
}

/**
 * Vérifie si l'utilisateur est un membre/adhérent
 * @returns {boolean}
 */
function isMembre() {
  const role = getUserRole();
  return role === 'membre' || role === 'adherent' || role === 'MEMBRE';
}

/* ============================================================
   3. GESTION DES PERMISSIONS
   ============================================================ */

/**
 * Vérifie si l'utilisateur possède une permission donnée
 * @param {string} perm - Ex: 'organisations.valider' ou 'membres.creer'
 * @returns {boolean}
 */
function hasPermission(perm) {
  // Admin a toutes les permissions
  if (isAdmin()) return true;

  try {
    const data = sessionStorage.getItem(AUTH_KEYS.PERMISSIONS);
    if (!data) return false;
    const permissions = JSON.parse(data);
    // Vérification exacte ou wildcard module.*
    return permissions.includes(perm)
      || permissions.includes(perm.split('.')[0] + '.*')
      || permissions.includes('*');
  } catch {
    return false;
  }
}

/**
 * Retourne les menus autorisés pour l'utilisateur
 * @returns {Array}
 */
function getMenus() {
  try {
    const data = sessionStorage.getItem(AUTH_KEYS.MENUS);
    return data ? JSON.parse(data) : [];
  } catch {
    return [];
  }
}

/* ============================================================
   4. CONNEXION / DÉCONNEXION
   ============================================================ */

/**
 * Effectue la connexion via l'API et stocke la session
 * @param {string} login
 * @param {string} motdepasse
 * @returns {Promise<{success: boolean, user?: object, error?: string}>}
 */
async function login(login, motdepasse) {
  try {
    const resp = await api.post('/auth/login', { login, motdepasse });

    if (!resp || !resp.success) {
      return { success: false, error: resp?.message || 'Identifiants incorrects' };
    }

    const { utilisateur, menus, permissions, token } = resp.data;
    _storeUser(utilisateur, menus, permissions, token);

    return { success: true, user: utilisateur };

  } catch (err) {
    const msg = err?.data?.message || err?.message || 'Erreur de connexion';
    return { success: false, error: msg };
  }
}

/**
 * Déconnecte l'utilisateur : appel API + nettoyage local
 */
async function logout() {
  try {
    await api.post('/auth/logout');
  } catch (e) {
    // Ignorer les erreurs de déconnexion
  } finally {
    _clearSession();
    window.location.href = '/index.html';
  }
}

/* ============================================================
   5. UTILITAIRES INTERNES
   ============================================================ */

/**
 * Stocke les données de session dans sessionStorage
 * @private
 */
function _storeUser(utilisateur, menus, permissions, token) {
  if (utilisateur)  sessionStorage.setItem(AUTH_KEYS.USER,        JSON.stringify(utilisateur));
  if (menus)        sessionStorage.setItem(AUTH_KEYS.MENUS,       JSON.stringify(menus));
  if (permissions)  sessionStorage.setItem(AUTH_KEYS.PERMISSIONS, JSON.stringify(permissions));
  if (token)        sessionStorage.setItem(AUTH_KEYS.TOKEN,        token);
}

/**
 * Nettoie la session locale
 * @private
 */
function _clearSession() {
  Object.values(AUTH_KEYS).forEach(k => sessionStorage.removeItem(k));
}

/**
 * Redirige vers la page de login
 * @private
 */
function _redirectToLogin(reason) {
  _clearSession();
  const base = window.location.pathname.includes('/pages/') ? '../index.html' : '/index.html';
  window.location.href = `${base}?reason=${reason}`;
}

/* ============================================================
   6. REDIRECTION POST-LOGIN SELON LE PROFIL
   ============================================================ */

/**
 * Redirige l'utilisateur vers son dashboard selon son rôle
 * @param {object} user - L'utilisateur connecté
 */
function redirectToDashboard(user) {
  if (!user) return;

  const role = user.profil || user.role || '';

  if (role === 'admin_plateforme' || role === 'admin' || role === 'ADMIN') {
    window.location.href = '/public/pages/dashboard-admin.html';
  } else if (role === 'representant' || role === 'REPRESENTANT') {
    window.location.href = '/public/pages/dashboard-org.html';
  } else if (role === 'membre' || role === 'adherent' || role === 'MEMBRE') {
    window.location.href = '/public/pages/dashboard-membre.html';
  } else {
    // Fallback : dashboard admin
    window.location.href = '/public/pages/dashboard-admin.html';
  }
}

/* ============================================================
   7. PROTECTION DES ÉLÉMENTS UI SELON PERMISSIONS
   ============================================================ */

/**
 * Masque les éléments [data-perm="..."] si l'utilisateur n'a pas la permission
 * À appeler après checkAuth()
 */
function applyPermissionVisibility() {
  document.querySelectorAll('[data-perm]').forEach(el => {
    const perm = el.getAttribute('data-perm');
    if (!hasPermission(perm)) {
      el.style.display = 'none';
    }
  });

  document.querySelectorAll('[data-role]').forEach(el => {
    const role = el.getAttribute('data-role');
    const roles = role.split(',').map(r => r.trim());
    const userRole = getUserRole();
    if (!roles.includes(userRole) && !isAdmin()) {
      el.style.display = 'none';
    }
  });
}
