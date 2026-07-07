/**
 * OMUTASS — Layout commun (sidebar + topbar)
 * Injecté sur toutes les pages protégées de l'application
 * Version 1.0.0
 */

/* ============================================================
   DÉFINITION DES MENUS PAR DÉFAUT PAR RÔLE
   ============================================================ */

const MENUS_ADMIN = [
  {
    section: 'Principal',
    items: [
      { icon: '📊', label: 'Tableau de bord', href: '/public/pages/dashboard-admin.html', key: 'dashboard' },
    ]
  },
  {
    section: 'Gestion',
    items: [
      { icon: '🏢', label: 'Organisations',   href: '/public/pages/organisations.html',   key: 'organisations' },
      { icon: '👥', label: 'Membres',         href: '/public/pages/membres.html',         key: 'membres' },
      { icon: '💰', label: 'Cotisations',     href: '/public/pages/cotisations.html',     key: 'cotisations' },
      { icon: '📤', label: 'Décaissements',   href: '/public/pages/decaissements.html',   key: 'decaissements' },
      { icon: '🔍', label: 'Opportunités',    href: '/public/pages/opportunites.html',    key: 'opportunites' },
    ]
  },
  {
    section: 'Administration',
    items: [
      { icon: '👤', label: 'Utilisateurs',    href: '/public/pages/utilisateurs.html',    key: 'utilisateurs' },
      { icon: '📋', label: 'Piste d\'audit',  href: '/public/pages/audit.html',           key: 'audit' },
      { icon: '✉️', label: 'Messagerie',      href: '/public/pages/messagerie.html',      key: 'messagerie', badge: 0 },
      { icon: '⚙️', label: 'Paramètres',      href: '/public/pages/parametres.html',      key: 'parametres' },
    ]
  }
];

const MENUS_REPRESENTANT = [
  {
    section: 'Principal',
    items: [
      { icon: '📊', label: 'Tableau de bord', href: '/public/pages/dashboard-org.html',  key: 'dashboard' },
    ]
  },
  {
    section: 'Mon Organisation',
    items: [
      { icon: '🏢', label: 'Mon Organisation', href: '/public/pages/organisation-detail.html', key: 'organisation' },
      { icon: '👥', label: 'Membres',          href: '/public/pages/membres.html',         key: 'membres' },
      { icon: '💰', label: 'Cotisations',      href: '/public/pages/cotisations.html',     key: 'cotisations' },
      { icon: '📤', label: 'Décaissements',    href: '/public/pages/decaissements.html',   key: 'decaissements' },
      { icon: '🔍', label: 'Opportunités',     href: '/public/pages/opportunites.html',    key: 'opportunites' },
      { icon: '✉️', label: 'Messagerie',       href: '/public/pages/messagerie.html',      key: 'messagerie', badge: 0 },
    ]
  }
];

const MENUS_MEMBRE = [
  {
    section: 'Principal',
    items: [
      { icon: '📊', label: 'Mon espace',      href: '/public/pages/dashboard-membre.html', key: 'dashboard' },
      { icon: '💰', label: 'Mes cotisations', href: '/public/pages/cotisations.html',      key: 'cotisations' },
      { icon: '📤', label: 'Mes demandes',    href: '/public/pages/decaissements.html',    key: 'decaissements' },
      { icon: '🔍', label: 'Opportunités',    href: '/public/pages/opportunites.html',     key: 'opportunites' },
      { icon: '✉️', label: 'Messagerie',      href: '/public/pages/messagerie.html',       key: 'messagerie', badge: 0 },
    ]
  }
];

/* ============================================================
   INITIALISATION DU LAYOUT
   ============================================================ */

/**
 * Point d'entrée principal — à appeler dans chaque page protégée
 * après checkAuth()
 */
async function initLayout() {
  const user = getUser();
  if (!user) return;

  injectSidebar(user);
  injectTopbar(user);
  markActiveNavItem();
  initSidebarToggle();
  initUserDropdown();
  initLangSelector();
  startNotifPolling();
  applyPermissionVisibility();
}

/* ============================================================
   SIDEBAR
   ============================================================ */

/**
 * Construit et injecte la sidebar selon le rôle de l'utilisateur
 * @param {object} user
 */
function injectSidebar(user) {
  const sidebar = document.getElementById('sidebar');
  if (!sidebar) return;

  // Choisir les menus selon le rôle
  const role = user.profil || user.role || '';
  let menus;

  if (role === 'admin_plateforme' || role === 'admin' || role === 'ADMIN') {
    menus = MENUS_ADMIN;
  } else if (role === 'representant' || role === 'REPRESENTANT') {
    menus = MENUS_REPRESENTANT;
  } else {
    menus = MENUS_MEMBRE;
  }

  // Surcharger avec les menus de l'API si disponibles
  const apiMenus = getMenus();
  // (Les menus API ont la même structure, ou on garde les défauts)

  // Initiales de l'utilisateur pour l'avatar
  const initiales = _getInitials(user.prenom, user.nom);
  const orgName   = user.organisation_nom || user.nom_organisation || '';
  const orgType   = user.organisation_type || '';

  sidebar.innerHTML = `
    <!-- Logo -->
    <div class="sidebar-logo">
      <div class="logo-icon">🤝</div>
      <div class="logo-text">
        <strong>OMUTASS</strong>
        <span>Gestion d'entraide</span>
      </div>
    </div>

    <!-- Badge organisation (pour representant) -->
    ${orgName ? `
    <div class="sidebar-org">
      <div class="org-name">🏢 ${orgName}</div>
      ${orgType ? `<div class="org-type">${orgType}</div>` : ''}
    </div>
    ` : ''}

    <!-- Navigation -->
    <nav class="sidebar-nav">
      ${menus.map(section => `
        <div class="sidebar-section">
          <div class="sidebar-section-title">${section.section}</div>
          ${section.items.map(item => `
            <div class="nav-item">
              <a href="${item.href}" class="nav-link" data-key="${item.key}">
                <span class="nav-icon">${item.icon}</span>
                <span class="nav-label">${item.label}</span>
                ${item.badge !== undefined ? `<span class="nav-badge notif-count-${item.key}" style="display:${item.badge > 0 ? 'block' : 'none'}">${item.badge}</span>` : ''}
              </a>
            </div>
          `).join('')}
        </div>
      `).join('')}
    </nav>

    <!-- Pied de sidebar -->
    <div class="sidebar-footer">
      <div class="sidebar-user-mini" onclick="window.location.href='/public/pages/profil.html'">
        <div class="user-avatar-mini">${initiales}</div>
        <div class="user-info">
          <div class="user-name">${user.prenom || ''} ${user.nom || ''}</div>
          <div class="user-role">${_getRoleLabel(user.profil || user.role)}</div>
        </div>
      </div>
    </div>
  `;
}

/* ============================================================
   TOPBAR
   ============================================================ */

/**
 * Construit et injecte le topbar
 * @param {object} user
 */
function injectTopbar(user) {
  const topbar = document.getElementById('topbar');
  if (!topbar) return;

  const initiales = _getInitials(user.prenom, user.nom);
  const lang      = localStorage.getItem('omutass_lang') || 'fr';

  topbar.innerHTML = `
    <!-- Toggle sidebar mobile -->
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Menu">☰</button>

    <!-- Breadcrumb -->
    <div class="topbar-left">
      <nav class="breadcrumb" id="breadcrumb" aria-label="Fil d'Ariane">
        <span class="breadcrumb-item"><a href="#">OMUTASS</a></span>
        <span class="breadcrumb-separator">›</span>
        <span class="breadcrumb-item active" id="breadcrumbCurrent">…</span>
      </nav>
    </div>

    <!-- Actions droite -->
    <div class="topbar-right">

      <!-- Sélecteur langue -->
      <div class="lang-selector">
        <button class="lang-btn ${lang === 'fr' ? 'active' : ''}" data-lang="fr" onclick="setLanguage('fr')">FR</button>
        <button class="lang-btn ${lang === 'en' ? 'active' : ''}" data-lang="en" onclick="setLanguage('en')">EN</button>
      </div>

      <!-- Notifications -->
      <button class="notif-btn" id="notifBtn" aria-label="Notifications" onclick="window.location.href='/public/pages/messagerie.html'">
        🔔
        <span class="notif-badge" id="notifBadge">0</span>
      </button>

      <!-- Avatar utilisateur -->
      <div class="user-dropdown">
        <button class="user-btn" id="userBtn" aria-expanded="false">
          <div class="user-avatar">${initiales}</div>
          <span class="user-name">${user.prenom || ''} ${user.nom || ''}</span>
          <span class="chevron">▾</span>
        </button>
        <div class="dropdown-menu" id="userDropdownMenu">
          <div class="dropdown-menu-header">
            <div class="dm-name">${user.prenom || ''} ${user.nom || ''}</div>
            <div class="dm-email">${user.email || ''}</div>
          </div>
          <a class="dropdown-item" href="/public/pages/profil.html">
            <span class="di-icon">👤</span> Mon profil
          </a>
          <div class="dropdown-divider"></div>
          <button class="dropdown-item danger" onclick="logout()">
            <span class="di-icon">🚪</span> Déconnexion
          </button>
        </div>
      </div>

    </div>
  `;

  // Mettre à jour le breadcrumb avec la page courante
  _updateBreadcrumb();
}

/* ============================================================
   TOGGLE SIDEBAR MOBILE
   ============================================================ */

function initSidebarToggle() {
  const toggle  = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('sidebar');
  if (!toggle || !sidebar) return;

  // Créer l'overlay si absent
  let overlay = document.getElementById('sidebarOverlay');
  if (!overlay) {
    overlay = document.createElement('div');
    overlay.id        = 'sidebarOverlay';
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);
  }

  toggle.addEventListener('click', () => {
    const isOpen = sidebar.classList.toggle('mobile-open');
    overlay.classList.toggle('visible', isOpen);
    toggle.setAttribute('aria-expanded', isOpen);
  });

  overlay.addEventListener('click', () => {
    sidebar.classList.remove('mobile-open');
    overlay.classList.remove('visible');
    toggle.setAttribute('aria-expanded', 'false');
  });
}

/* ============================================================
   DROPDOWN UTILISATEUR
   ============================================================ */

function initUserDropdown() {
  const btn  = document.getElementById('userBtn');
  const menu = document.getElementById('userDropdownMenu');
  if (!btn || !menu) return;

  btn.addEventListener('click', (e) => {
    e.stopPropagation();
    const isOpen = menu.classList.toggle('open');
    btn.setAttribute('aria-expanded', isOpen);
  });

  // Fermer au clic extérieur
  document.addEventListener('click', (e) => {
    if (!btn.contains(e.target) && !menu.contains(e.target)) {
      menu.classList.remove('open');
      btn.setAttribute('aria-expanded', 'false');
    }
  });
}

/* ============================================================
   SÉLECTEUR DE LANGUE
   ============================================================ */

function initLangSelector() {
  document.querySelectorAll('.lang-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      setLanguage(btn.dataset.lang);
    });
  });
}

/* ============================================================
   MARQUER L'ITEM DE MENU ACTIF
   ============================================================ */

function markActiveNavItem() {
  const currentPath = window.location.pathname;

  document.querySelectorAll('.nav-link').forEach(link => {
    const href      = link.getAttribute('href') || '';
    const linkPath  = href.split('?')[0];

    // Comparaison par nom de fichier
    const currentFile = currentPath.split('/').pop();
    const linkFile    = linkPath.split('/').pop();

    if (linkFile && currentFile && linkFile === currentFile) {
      link.classList.add('active');
      // Ouvrir le sous-menu parent si nécessaire
      const parentItem = link.closest('.nav-item');
      if (parentItem) {
        const parentMenu = parentItem.closest('.nav-submenu');
        if (parentMenu) {
          parentMenu.closest('.nav-item')?.classList.add('open');
        }
      }
    }
  });
}

/* ============================================================
   POLLING NOTIFICATIONS
   ============================================================ */

let _notifPollingInterval = null;

/**
 * Lance le polling des notifications non lues toutes les 30s
 */
function startNotifPolling() {
  _updateNotifBadge(); // Appel immédiat
  _notifPollingInterval = setInterval(_updateNotifBadge, 30000);
}

/** @private */
async function _updateNotifBadge() {
  try {
    const resp = await api.get('/notifications/unread-count');
    if (!resp || !resp.success) return;

    const count = resp.data?.count || resp.data || 0;
    const badge = document.getElementById('notifBadge');
    if (badge) {
      badge.textContent = count > 99 ? '99+' : count;
      badge.classList.toggle('visible', count > 0);
    }

    // Mettre à jour le badge messagerie dans la sidebar
    const msgBadge = document.querySelector('.notif-count-messagerie');
    if (msgBadge) {
      msgBadge.textContent = count;
      msgBadge.style.display = count > 0 ? 'block' : 'none';
    }
  } catch {
    // Silencieux pour ne pas spammer les erreurs
  }
}

/**
 * Arrête le polling (utile lors de la déconnexion)
 */
function stopNotifPolling() {
  if (_notifPollingInterval) {
    clearInterval(_notifPollingInterval);
    _notifPollingInterval = null;
  }
}

/* ============================================================
   UTILITAIRES INTERNES
   ============================================================ */

/** @private - Obtenir les initiales */
function _getInitials(prenom, nom) {
  const p = (prenom || '').charAt(0).toUpperCase();
  const n = (nom || '').charAt(0).toUpperCase();
  return (p + n) || '?';
}

/** @private - Libellé du rôle */
function _getRoleLabel(role) {
  const labels = {
    'admin_plateforme': 'Administrateur plateforme',
    'admin':            'Administrateur',
    'ADMIN':            'Administrateur',
    'representant':     'Représentant d\'organisation',
    'REPRESENTANT':     'Représentant',
    'membre':           'Membre / Adhérent',
    'adherent':         'Adhérent',
    'MEMBRE':           'Membre',
  };
  return labels[role] || role || 'Utilisateur';
}

/** @private - Mise à jour du breadcrumb selon l'URL */
function _updateBreadcrumb() {
  const currentEl = document.getElementById('breadcrumbCurrent');
  if (!currentEl) return;

  const file = window.location.pathname.split('/').pop().replace('.html', '');

  const pageTitles = {
    'dashboard-admin':   '📊 Tableau de bord',
    'dashboard-org':     '📊 Tableau de bord',
    'dashboard-membre':  '📊 Mon espace',
    'organisations':     '🏢 Organisations',
    'organisation-detail': '🏢 Détail organisation',
    'membres':           '👥 Membres',
    'membre-detail':     '👥 Fiche membre',
    'cotisations':       '💰 Cotisations',
    'recu-cotisation':   '💰 Reçu de paiement',
    'decaissements':     '📤 Décaissements',
    'opportunites':      '🔍 Opportunités',
    'messagerie':        '✉️ Messagerie',
    'audit':             '📋 Piste d\'audit',
    'parametres':        '⚙️ Paramètres',
    'utilisateurs':      '👤 Utilisateurs',
    'profil':            '👤 Mon profil',
  };

  currentEl.textContent = pageTitles[file] || file;
}

/* ============================================================
   AUTO-INIT
   ============================================================ */

// Sera appelé dans chaque page après checkAuth()
// Exemple d'usage dans les pages :
//   document.addEventListener('DOMContentLoaded', async () => {
//     await checkAuth();
//     await initLayout();
//     ...
//   });
