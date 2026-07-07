/**
 * OMUTASS — Utilitaires JavaScript globaux
 * Fonctions partagées par tous les modules de l'application
 * Version 1.0.0
 */

/* ============================================================
   1. INTERNATIONALISATION (i18n)
   ============================================================ */

/** Dictionnaire de traductions FR/EN */
const TRANSLATIONS = {
  /* --- Navigation & Général --- */
  'dashboard':          { fr: 'Tableau de bord',    en: 'Dashboard' },
  'organisations':      { fr: 'Organisations',       en: 'Organizations' },
  'membres':            { fr: 'Membres',             en: 'Members' },
  'cotisations':        { fr: 'Cotisations',         en: 'Contributions' },
  'decaissements':      { fr: 'Décaissements',       en: 'Disbursements' },
  'opportunites':       { fr: 'Opportunités',        en: 'Opportunities' },
  'messagerie':         { fr: 'Messagerie',          en: 'Messaging' },
  'notifications':      { fr: 'Notifications',       en: 'Notifications' },
  'parametres':         { fr: 'Paramètres',          en: 'Settings' },
  'audit':              { fr: 'Piste d\'audit',      en: 'Audit Trail' },
  'utilisateurs':       { fr: 'Utilisateurs',        en: 'Users' },
  'profil':             { fr: 'Mon profil',          en: 'My Profile' },
  'deconnexion':        { fr: 'Déconnexion',         en: 'Logout' },
  'accueil':            { fr: 'Accueil',             en: 'Home' },

  /* --- Actions --- */
  'ajouter':            { fr: 'Ajouter',             en: 'Add' },
  'modifier':           { fr: 'Modifier',            en: 'Edit' },
  'supprimer':          { fr: 'Supprimer',           en: 'Delete' },
  'enregistrer':        { fr: 'Enregistrer',         en: 'Save' },
  'annuler':            { fr: 'Annuler',             en: 'Cancel' },
  'confirmer':          { fr: 'Confirmer',           en: 'Confirm' },
  'valider':            { fr: 'Valider',             en: 'Validate' },
  'rejeter':            { fr: 'Rejeter',             en: 'Reject' },
  'rechercher':         { fr: 'Rechercher',          en: 'Search' },
  'filtrer':            { fr: 'Filtrer',             en: 'Filter' },
  'exporter':           { fr: 'Exporter CSV',        en: 'Export CSV' },
  'imprimer':           { fr: 'Imprimer',            en: 'Print' },
  'voir':               { fr: 'Voir',                en: 'View' },
  'fermer':             { fr: 'Fermer',              en: 'Close' },
  'charger':            { fr: 'Charger',             en: 'Load' },
  'envoyer':            { fr: 'Envoyer',             en: 'Send' },
  'telecharger':        { fr: 'Télécharger',         en: 'Download' },
  'upload':             { fr: 'Importer',            en: 'Upload' },
  'postuler':           { fr: 'Postuler',            en: 'Apply' },
  'publier':            { fr: 'Publier',             en: 'Publish' },
  'archiver':           { fr: 'Archiver',            en: 'Archive' },

  /* --- Statuts --- */
  'actif':              { fr: 'Actif',               en: 'Active' },
  'inactif':            { fr: 'Inactif',             en: 'Inactive' },
  'suspendu':           { fr: 'Suspendu',            en: 'Suspended' },
  'exclu':              { fr: 'Exclu',               en: 'Excluded' },
  'en_attente':         { fr: 'En attente',          en: 'Pending' },
  'valide':             { fr: 'Validé',              en: 'Validated' },
  'rejete':             { fr: 'Rejeté',              en: 'Rejected' },
  'paye':               { fr: 'Payé',                en: 'Paid' },
  'impaye':             { fr: 'Impayé',              en: 'Unpaid' },
  'partiel':            { fr: 'Partiel',             en: 'Partial' },
  'ouvert':             { fr: 'Ouvert',              en: 'Open' },
  'ferme':              { fr: 'Fermé',               en: 'Closed' },
  'effectue':           { fr: 'Effectué',            en: 'Completed' },

  /* --- Organisations --- */
  'nom_org':            { fr: 'Nom organisation',    en: 'Organization name' },
  'sigle':              { fr: 'Sigle',               en: 'Acronym' },
  'type_org':           { fr: 'Type',                en: 'Type' },
  'categorie':          { fr: 'Catégorie',           en: 'Category' },
  'secteur':            { fr: 'Secteur',             en: 'Sector' },
  'recepisse':          { fr: 'N° Récépissé',        en: 'Receipt No.' },
  'nif':                { fr: 'N° Fiscal (NIF)',     en: 'Tax ID (NIF)' },
  'date_creation':      { fr: 'Date de création',    en: 'Creation date' },
  'description':        { fr: 'Description',         en: 'Description' },
  'logo':               { fr: 'Logo',                en: 'Logo' },
  'valider_org':        { fr: 'Valider l\'organisation', en: 'Validate organization' },
  'nouvelle_org':       { fr: 'Nouvelle organisation', en: 'New organization' },

  /* --- Membres --- */
  'nom':                { fr: 'Nom',                 en: 'Last name' },
  'prenom':             { fr: 'Prénom',              en: 'First name' },
  'nom_complet':        { fr: 'Nom complet',         en: 'Full name' },
  'date_naissance':     { fr: 'Date de naissance',   en: 'Date of birth' },
  'lieu_naissance':     { fr: 'Lieu de naissance',   en: 'Place of birth' },
  'sexe':               { fr: 'Sexe',                en: 'Gender' },
  'masculin':           { fr: 'Masculin',            en: 'Male' },
  'feminin':            { fr: 'Féminin',             en: 'Female' },
  'telephone':          { fr: 'Téléphone',           en: 'Phone' },
  'email':              { fr: 'Email',               en: 'Email' },
  'adresse':            { fr: 'Adresse',             en: 'Address' },
  'profession':         { fr: 'Profession',          en: 'Profession' },
  'fonction':           { fr: 'Fonction',            en: 'Role/Function' },
  'date_adhesion':      { fr: 'Date d\'adhésion',    en: 'Membership date' },
  'numero_membre':      { fr: 'N° Membre',           en: 'Member No.' },
  'beneficiaires':      { fr: 'Bénéficiaires',       en: 'Beneficiaries' },
  'pieces_identite':    { fr: 'Pièces d\'identité',  en: 'Identity documents' },
  'ajouter_membre':     { fr: 'Ajouter un membre',   en: 'Add member' },

  /* --- Cotisations --- */
  'montant':            { fr: 'Montant',             en: 'Amount' },
  'montant_attendu':    { fr: 'Montant attendu',     en: 'Expected amount' },
  'montant_collecte':   { fr: 'Montant collecté',    en: 'Collected amount' },
  'mode_paiement':      { fr: 'Mode de paiement',    en: 'Payment method' },
  'reference':          { fr: 'Référence',           en: 'Reference' },
  'date_paiement':      { fr: 'Date de paiement',    en: 'Payment date' },
  'penalite':           { fr: 'Pénalité',            en: 'Penalty' },
  'retardataires':      { fr: 'Retardataires',       en: 'Late payers' },
  'paiements':          { fr: 'Paiements',           en: 'Payments' },
  'enreg_paiement':     { fr: 'Enregistrer un paiement', en: 'Record payment' },
  'recu_paiement':      { fr: 'Reçu de paiement',   en: 'Payment receipt' },
  'periode':            { fr: 'Période',             en: 'Period' },
  'frequence':          { fr: 'Fréquence',           en: 'Frequency' },
  'mensuelle':          { fr: 'Mensuelle',           en: 'Monthly' },
  'trimestrielle':      { fr: 'Trimestrielle',       en: 'Quarterly' },
  'annuelle':           { fr: 'Annuelle',            en: 'Annual' },

  /* --- Décaissements --- */
  'objet':              { fr: 'Objet',               en: 'Subject' },
  'beneficiaire':       { fr: 'Bénéficiaire',        en: 'Beneficiary' },
  'motif':              { fr: 'Motif',               en: 'Reason' },
  'observation':        { fr: 'Observation',         en: 'Observation' },
  'justificatif':       { fr: 'Justificatif',        en: 'Supporting document' },
  'demande_decaissement': { fr: 'Demande de décaissement', en: 'Disbursement request' },
  'valider_decaissement': { fr: 'Valider le décaissement', en: 'Validate disbursement' },

  /* --- Géographie --- */
  'pays':               { fr: 'Pays',               en: 'Country' },
  'region':             { fr: 'Région',             en: 'Region' },
  'departement':        { fr: 'Département',        en: 'Department' },
  'commune':            { fr: 'Commune',            en: 'Municipality' },
  'ville':              { fr: 'Ville',              en: 'City' },
  'quartier':           { fr: 'Quartier',           en: 'District' },
  'rue':                { fr: 'Rue/Avenue',         en: 'Street/Avenue' },

  /* --- Messages --- */
  'nouveau_message':    { fr: 'Nouveau message',    en: 'New message' },
  'destinataire':       { fr: 'Destinataire',       en: 'Recipient' },
  'expediteur':         { fr: 'Expéditeur',         en: 'Sender' },
  'sujet':              { fr: 'Sujet',              en: 'Subject' },
  'contenu':            { fr: 'Contenu',            en: 'Content' },
  'repondre':           { fr: 'Répondre',           en: 'Reply' },
  'messages_prives':    { fr: 'Messages privés',    en: 'Private messages' },
  'annonces':           { fr: 'Annonces',           en: 'Announcements' },
  'lu':                 { fr: 'Lu',                 en: 'Read' },
  'non_lu':             { fr: 'Non lu',             en: 'Unread' },

  /* --- Tableaux --- */
  'actions':            { fr: 'Actions',            en: 'Actions' },
  'statut':             { fr: 'Statut',             en: 'Status' },
  'date':               { fr: 'Date',               en: 'Date' },
  'total':              { fr: 'Total',              en: 'Total' },
  'aucun_resultat':     { fr: 'Aucun résultat trouvé', en: 'No results found' },
  'chargement':         { fr: 'Chargement...',      en: 'Loading...' },
  'page':               { fr: 'Page',               en: 'Page' },
  'sur':                { fr: 'sur',                en: 'of' },
  'resultats':          { fr: 'résultats',          en: 'results' },

  /* --- Formulaires --- */
  'champ_requis':       { fr: 'Ce champ est obligatoire', en: 'This field is required' },
  'email_invalide':     { fr: 'Email invalide',     en: 'Invalid email' },
  'mot_de_passe':       { fr: 'Mot de passe',       en: 'Password' },
  'confirmer_mdp':      { fr: 'Confirmer le mot de passe', en: 'Confirm password' },
  'identifiant':        { fr: 'Identifiant',        en: 'Username' },
  'connexion':          { fr: 'Connexion',          en: 'Login' },
  'se_connecter':       { fr: 'Se connecter',       en: 'Sign in' },
  'mdp_oublie':         { fr: 'Mot de passe oublié ?', en: 'Forgot password?' },

  /* --- Audit --- */
  'journal_audit':      { fr: 'Journal d\'audit',  en: 'Audit log' },
  'utilisateur':        { fr: 'Utilisateur',       en: 'User' },
  'module':             { fr: 'Module',            en: 'Module' },
  'operation':          { fr: 'Opération',         en: 'Operation' },
  'ancienne_valeur':    { fr: 'Ancienne valeur',   en: 'Old value' },
  'nouvelle_valeur':    { fr: 'Nouvelle valeur',   en: 'New value' },
  'adresse_ip':         { fr: 'Adresse IP',        en: 'IP address' },

  /* --- Confirmations --- */
  'confirm_supprimer':  { fr: 'Confirmer la suppression ?', en: 'Confirm deletion?' },
  'confirm_valider':    { fr: 'Confirmer la validation ?',  en: 'Confirm validation?' },
  'confirm_rejeter':    { fr: 'Confirmer le rejet ?',       en: 'Confirm rejection?' },
  'action_irreversible':{ fr: 'Cette action est irréversible.', en: 'This action cannot be undone.' },

  /* --- Toasts & Alertes --- */
  'succes_enregistrement': { fr: 'Enregistrement réussi !', en: 'Successfully saved!' },
  'succes_suppression':    { fr: 'Suppression réussie !',   en: 'Successfully deleted!' },
  'erreur_generique':      { fr: 'Une erreur est survenue.', en: 'An error occurred.' },
};

/**
 * Retourne la traduction d'une clé selon la langue active
 * @param {string} key - Clé dans TRANSLATIONS
 * @returns {string}
 */
function i18n(key) {
  const lang = localStorage.getItem('omutass_lang') || 'fr';
  const entry = TRANSLATIONS[key];
  if (!entry) return key; // Retourne la clé si non trouvée
  return entry[lang] || entry['fr'] || key;
}

/**
 * Change la langue de l'application et met à jour les éléments [data-i18n]
 * @param {string} lang - 'fr' ou 'en'
 */
function setLanguage(lang) {
  localStorage.setItem('omutass_lang', lang);
  // Mettre à jour tous les éléments avec data-i18n
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    el.textContent = i18n(key);
  });
  // Mettre à jour les placeholders
  document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
    const key = el.getAttribute('data-i18n-placeholder');
    el.placeholder = i18n(key);
  });
  // Mettre à jour les boutons de langue dans le header
  document.querySelectorAll('.lang-btn').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.lang === lang);
  });
}

/* ============================================================
   2. FORMATAGE DATE
   ============================================================ */

/**
 * Formate une date en DD/MM/YYYY (fr) ou MM/DD/YYYY (en)
 * @param {string|Date} dateStr
 * @param {string} locale - 'fr' ou 'en'
 * @returns {string}
 */
function formatDate(dateStr, locale) {
  if (!dateStr) return '—';
  locale = locale || localStorage.getItem('omutass_lang') || 'fr';

  try {
    const d = new Date(dateStr);
    if (isNaN(d.getTime())) return dateStr;

    const day   = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year  = d.getFullYear();

    if (locale === 'en') return `${month}/${day}/${year}`;
    return `${day}/${month}/${year}`;
  } catch {
    return dateStr;
  }
}

/**
 * Formate une date + heure
 * @param {string|Date} dateStr
 * @returns {string}
 */
function formatDateTime(dateStr) {
  if (!dateStr) return '—';
  try {
    const d = new Date(dateStr);
    if (isNaN(d.getTime())) return dateStr;
    const day   = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year  = d.getFullYear();
    const hh    = String(d.getHours()).padStart(2, '0');
    const mm    = String(d.getMinutes()).padStart(2, '0');
    return `${day}/${month}/${year} ${hh}:${mm}`;
  } catch {
    return dateStr;
  }
}

/**
 * Retourne une date relative ("il y a 2 jours")
 * @param {string|Date} dateStr
 * @returns {string}
 */
function timeAgo(dateStr) {
  if (!dateStr) return '';
  const lang = localStorage.getItem('omutass_lang') || 'fr';
  const d    = new Date(dateStr);
  const now  = new Date();
  const diff = Math.floor((now - d) / 1000); // secondes

  if (diff < 60)    return lang === 'fr' ? 'À l\'instant' : 'Just now';
  if (diff < 3600)  return lang === 'fr' ? `Il y a ${Math.floor(diff/60)} min` : `${Math.floor(diff/60)}m ago`;
  if (diff < 86400) return lang === 'fr' ? `Il y a ${Math.floor(diff/3600)}h` : `${Math.floor(diff/3600)}h ago`;
  if (diff < 604800)return lang === 'fr' ? `Il y a ${Math.floor(diff/86400)} j` : `${Math.floor(diff/86400)}d ago`;
  return formatDate(dateStr);
}

/* ============================================================
   3. FORMATAGE MONÉTAIRE
   ============================================================ */

/** Correspondance devise → séparateur milliers */
const CURRENCY_FORMATS = {
  XOF: { symbol: 'FCFA', decimals: 0, sep: ' ' },
  XAF: { symbol: 'FCFA', decimals: 0, sep: ' ' },
  NGN: { symbol: '₦',    decimals: 2, sep: ',' },
  MGA: { symbol: 'Ar',   decimals: 0, sep: '.' },
  EUR: { symbol: '€',    decimals: 2, sep: ' ' },
  USD: { symbol: '$',    decimals: 2, sep: ',' },
};

/**
 * Formate un montant monétaire
 * @param {number|string} amount
 * @param {string} devise - Code ISO (XOF, NGN, etc.)
 * @returns {string}
 */
function formatCurrency(amount, devise) {
  devise = devise || 'XOF';
  const num = parseFloat(amount);
  if (isNaN(num)) return '—';

  const fmt = CURRENCY_FORMATS[devise] || CURRENCY_FORMATS.XOF;

  // Formater avec séparateur milliers
  const parts = num.toFixed(fmt.decimals).split('.');
  parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, fmt.sep);

  const formatted = fmt.decimals > 0 ? parts.join(',') : parts[0];
  return `${formatted} ${fmt.symbol}`;
}

/* ============================================================
   4. FORMATAGE TÉLÉPHONE
   ============================================================ */

/**
 * Formate un numéro de téléphone africain
 * @param {string} phone
 * @returns {string}
 */
function formatPhone(phone) {
  if (!phone) return '—';
  const cleaned = phone.replace(/\D/g, '');

  // Format international +XXX XX XX XX XX
  if (cleaned.length >= 10) {
    if (cleaned.startsWith('00')) {
      const digits = cleaned.slice(2);
      return `+${digits.slice(0,3)} ${digits.slice(3,5)} ${digits.slice(5,7)} ${digits.slice(7,9)} ${digits.slice(9)}`.trim();
    }
    if (cleaned.startsWith('+')) {
      return phone; // Déjà formaté
    }
    // Numéro local 8 chiffres (WAEMU)
    if (cleaned.length === 8) {
      return `${cleaned.slice(0,2)} ${cleaned.slice(2,4)} ${cleaned.slice(4,6)} ${cleaned.slice(6,8)}`;
    }
    // Numéro 10 chiffres (Nigéria, etc.)
    if (cleaned.length === 10) {
      return `${cleaned.slice(0,3)} ${cleaned.slice(3,6)} ${cleaned.slice(6,8)} ${cleaned.slice(8)}`;
    }
  }
  return phone;
}

/* ============================================================
   5. TOASTS (notifications visuelles)
   ============================================================ */

/**
 * Affiche un toast de notification
 * @param {string} message - Message principal
 * @param {string} type    - 'success' | 'error' | 'warning' | 'info'
 * @param {number} duration - Durée en ms (0 = permanent)
 */
function showToast(message, type, duration) {
  type     = type || 'success';
  duration = (duration === undefined) ? 3500 : duration;

  // Créer le conteneur si absent
  let container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const icons = {
    success: '✅',
    error:   '❌',
    warning: '⚠️',
    info:    'ℹ️'
  };

  const titles = {
    success: { fr: 'Succès',    en: 'Success' },
    error:   { fr: 'Erreur',    en: 'Error' },
    warning: { fr: 'Attention', en: 'Warning' },
    info:    { fr: 'Info',      en: 'Info' }
  };

  const lang  = localStorage.getItem('omutass_lang') || 'fr';
  const title = (titles[type] || titles.info)[lang];

  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.innerHTML = `
    <span class="toast-icon">${icons[type] || 'ℹ️'}</span>
    <div class="toast-content">
      <div class="toast-title">${title}</div>
      <div class="toast-message">${message}</div>
    </div>
    <button class="toast-close" aria-label="Fermer">✕</button>
  `;

  container.appendChild(toast);

  // Bouton de fermeture
  toast.querySelector('.toast-close').addEventListener('click', () => removeToast(toast));

  // Auto-suppression
  if (duration > 0) {
    setTimeout(() => removeToast(toast), duration);
  }

  return toast;
}

/** @private */
function removeToast(toast) {
  toast.classList.add('hiding');
  setTimeout(() => {
    if (toast.parentNode) toast.parentNode.removeChild(toast);
  }, 300);
}

/* ============================================================
   6. CONTRÔLE DES MODALS
   ============================================================ */

/**
 * Affiche une modal par son ID
 * @param {string} modalId
 */
function showModal(modalId) {
  const overlay = document.getElementById(modalId);
  if (!overlay) {
    console.warn(`[showModal] Modal introuvable : ${modalId}`);
    return;
  }
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';

  // Fermeture au clic sur l'overlay
  overlay.addEventListener('click', function handler(e) {
    if (e.target === overlay) {
      hideModal(modalId);
      overlay.removeEventListener('click', handler);
    }
  });

  // Fermeture avec Escape
  const escHandler = (e) => {
    if (e.key === 'Escape') {
      hideModal(modalId);
      document.removeEventListener('keydown', escHandler);
    }
  };
  document.addEventListener('keydown', escHandler);
}

/**
 * Masque une modal par son ID
 * @param {string} modalId
 */
function hideModal(modalId) {
  const overlay = document.getElementById(modalId);
  if (!overlay) return;
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}

/**
 * Initialise les boutons [data-modal-close] dans les modals
 */
function initModalCloseButtons() {
  document.addEventListener('click', (e) => {
    const closeBtn = e.target.closest('[data-modal-close]');
    if (closeBtn) {
      const modalId = closeBtn.getAttribute('data-modal-close')
        || closeBtn.closest('.modal-overlay')?.id;
      if (modalId) hideModal(modalId);
    }
  });
}

/* ============================================================
   7. DIALOGUE DE CONFIRMATION
   ============================================================ */

/**
 * Affiche une boîte de confirmation stylisée
 * @param {string} message - Message de confirmation
 * @param {object} options - { title, confirmText, cancelText, type }
 * @returns {Promise<boolean>}
 */
function confirmDialog(message, options) {
  options = options || {};
  const lang = localStorage.getItem('omutass_lang') || 'fr';

  const title       = options.title       || (lang === 'fr' ? 'Confirmation' : 'Confirm');
  const confirmText = options.confirmText || (lang === 'fr' ? 'Confirmer' : 'Confirm');
  const cancelText  = options.cancelText  || (lang === 'fr' ? 'Annuler'   : 'Cancel');
  const type        = options.type        || 'warning';

  const icons = { warning: '⚠️', danger: '🗑️', info: 'ℹ️', success: '✅' };
  const icon  = icons[type] || icons.warning;

  // Créer la modal de confirmation
  const id      = 'confirmModal_' + Date.now();
  const overlay = document.createElement('div');
  overlay.className = 'modal-overlay';
  overlay.id = id;
  overlay.innerHTML = `
    <div class="modal modal-sm">
      <div class="modal-header">
        <h4 class="modal-title">${title}</h4>
        <button class="modal-close" data-modal-close="${id}" aria-label="Fermer">✕</button>
      </div>
      <div class="modal-body">
        <div class="confirm-dialog">
          <div class="confirm-icon">${icon}</div>
          <p>${message}</p>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" id="${id}_cancel">${cancelText}</button>
        <button class="btn ${type === 'danger' ? 'btn-danger' : 'btn-primary'}" id="${id}_confirm">
          ${confirmText}
        </button>
      </div>
    </div>
  `;

  document.body.appendChild(overlay);

  return new Promise((resolve) => {
    const cleanup = (result) => {
      hideModal(id);
      setTimeout(() => {
        if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
      }, 300);
      resolve(result);
    };

    overlay.querySelector(`#${id}_confirm`).addEventListener('click', () => cleanup(true));
    overlay.querySelector(`#${id}_cancel`).addEventListener('click',  () => cleanup(false));
    overlay.querySelector(`[data-modal-close="${id}"]`).addEventListener('click', () => cleanup(false));

    showModal(id);
  });
}

/* ============================================================
   8. DEBOUNCE
   ============================================================ */

/**
 * @param {Function} fn
 * @param {number} delay - en ms
 * @returns {Function}
 */
function debounce(fn, delay) {
  let timer;
  return function(...args) {
    clearTimeout(timer);
    timer = setTimeout(() => fn.apply(this, args), delay);
  };
}

/* ============================================================
   9. PAGINATION HTML
   ============================================================ */

/**
 * Génère les boutons de pagination HTML
 * @param {number} currentPage
 * @param {number} totalPages
 * @param {Function} onPageChange - callback(page)
 * @returns {HTMLElement}
 */
function paginate(currentPage, totalPages, onPageChange) {
  const wrap = document.createElement('div');
  wrap.className = 'pagination-buttons';

  // Bouton précédent
  const prev = createPageBtn('‹', currentPage > 1, () => onPageChange(currentPage - 1));
  wrap.appendChild(prev);

  // Pages
  const pages = getPageNumbers(currentPage, totalPages);
  pages.forEach(p => {
    if (p === '...') {
      const ellipsis = document.createElement('span');
      ellipsis.textContent = '…';
      ellipsis.style.padding = '0 4px';
      ellipsis.style.color = 'var(--color-gray-500)';
      wrap.appendChild(ellipsis);
    } else {
      const btn = createPageBtn(p, true, () => onPageChange(p));
      if (p === currentPage) btn.classList.add('active');
      wrap.appendChild(btn);
    }
  });

  // Bouton suivant
  const next = createPageBtn('›', currentPage < totalPages, () => onPageChange(currentPage + 1));
  wrap.appendChild(next);

  return wrap;
}

/** @private */
function createPageBtn(label, enabled, onClick) {
  const btn = document.createElement('button');
  btn.className = 'page-btn';
  btn.textContent = label;
  btn.disabled = !enabled;
  if (enabled) btn.addEventListener('click', onClick);
  return btn;
}

/** @private */
function getPageNumbers(current, total) {
  if (total <= 7) return Array.from({length: total}, (_, i) => i + 1);
  if (current <= 4)       return [1, 2, 3, 4, 5, '...', total];
  if (current >= total-3) return [1, '...', total-4, total-3, total-2, total-1, total];
  return [1, '...', current-1, current, current+1, '...', total];
}

/* ============================================================
   10. URL ET QUERY STRING
   ============================================================ */

/**
 * Convertit un objet en query string
 * @param {object} params
 * @returns {string} - Ex: "page=1&per_page=20"
 */
function buildQueryString(params) {
  const filtered = Object.fromEntries(
    Object.entries(params).filter(([, v]) => v !== null && v !== undefined && v !== '')
  );
  return new URLSearchParams(filtered).toString();
}

/**
 * Lit un paramètre de l'URL
 * @param {string} name
 * @returns {string|null}
 */
function getUrlParam(name) {
  return new URLSearchParams(window.location.search).get(name);
}

/**
 * Met à jour un paramètre dans l'URL sans reload
 * @param {string} name
 * @param {string} value
 */
function setUrlParam(name, value) {
  const url = new URL(window.location.href);
  if (value === null || value === undefined || value === '') {
    url.searchParams.delete(name);
  } else {
    url.searchParams.set(name, value);
  }
  window.history.replaceState({}, '', url.toString());
}

/* ============================================================
   11. GÉNÉRATION DE TABLEAU HTML
   ============================================================ */

/**
 * Génère un tableau HTML dans un conteneur
 * @param {string} containerId - ID du conteneur
 * @param {Array}  columns - [{ key, label, render?, class? }]
 * @param {Array}  data    - Tableau d'objets
 * @param {object} options - { emptyMessage, rowClass?, onRowClick? }
 */
function renderTable(containerId, columns, data, options) {
  options = options || {};
  const container = document.getElementById(containerId);
  if (!container) return;

  if (!data || data.length === 0) {
    const lang = localStorage.getItem('omutass_lang') || 'fr';
    const msg  = options.emptyMessage || (lang === 'fr' ? 'Aucun résultat trouvé' : 'No results found');
    container.innerHTML = `
      <div class="empty-state">
        <div class="empty-icon">📋</div>
        <h3>${msg}</h3>
      </div>
    `;
    return;
  }

  const colsHTML = columns.map(col =>
    `<th class="${col.class || ''}">${col.label}</th>`
  ).join('');

  const rowsHTML = data.map((row, i) => {
    const rowClass = typeof options.rowClass === 'function' ? options.rowClass(row, i) : '';
    const cells = columns.map(col => {
      const val = col.render ? col.render(row[col.key], row, i) : (row[col.key] ?? '—');
      return `<td class="${col.class || ''}">${val}</td>`;
    }).join('');
    return `<tr class="${rowClass}" data-index="${i}">${cells}</tr>`;
  }).join('');

  container.innerHTML = `
    <div class="table-wrapper">
      <table class="table table-hover table-striped">
        <thead><tr>${colsHTML}</tr></thead>
        <tbody>${rowsHTML}</tbody>
      </table>
    </div>
  `;

  // Gestion du clic sur une ligne
  if (typeof options.onRowClick === 'function') {
    container.querySelectorAll('tbody tr').forEach((tr, i) => {
      tr.style.cursor = 'pointer';
      tr.addEventListener('click', () => options.onRowClick(data[i], i));
    });
  }
}

/* ============================================================
   12. EXPORT CSV
   ============================================================ */

/**
 * Exporte un tableau de données en CSV et déclenche le téléchargement
 * @param {Array}  columns - [{ key, label }]
 * @param {Array}  data
 * @param {string} filename
 */
function exportCSV(columns, data, filename) {
  filename = filename || 'export.csv';
  const BOM = '\uFEFF'; // BOM UTF-8 pour Excel

  const headers = columns.map(c => `"${c.label}"`).join(';');
  const rows    = data.map(row =>
    columns.map(c => {
      const val = row[c.key] ?? '';
      return `"${String(val).replace(/"/g, '""')}"`;
    }).join(';')
  );

  const csv  = BOM + [headers, ...rows].join('\r\n');
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const url  = URL.createObjectURL(blob);

  const a    = document.createElement('a');
  a.href     = url;
  a.download = filename;
  a.click();
  URL.revokeObjectURL(url);
}

/* ============================================================
   13. VALIDATION FORMULAIRE
   ============================================================ */

/**
 * Valide un formulaire HTML et affiche les erreurs inline
 * @param {string|HTMLFormElement} formId
 * @returns {boolean} - true si valide
 */
function validateForm(formId) {
  const form = typeof formId === 'string' ? document.getElementById(formId) : formId;
  if (!form) return false;

  let valid = true;

  form.querySelectorAll('[required]').forEach(el => {
    const val = el.value.trim();
    if (!val) {
      setFieldInvalid(el, i18n('champ_requis'));
      valid = false;
    } else {
      setFieldValid(el);
    }
  });

  form.querySelectorAll('[type="email"]').forEach(el => {
    if (el.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value)) {
      setFieldInvalid(el, i18n('email_invalide'));
      valid = false;
    }
  });

  return valid;
}

/** @private */
function setFieldInvalid(el, message) {
  el.classList.add('is-invalid');
  el.classList.remove('is-valid');
  let feedback = el.nextElementSibling;
  if (!feedback || !feedback.classList.contains('invalid-feedback')) {
    feedback = document.createElement('div');
    feedback.className = 'invalid-feedback';
    el.parentNode.insertBefore(feedback, el.nextSibling);
  }
  feedback.textContent = message;
}

/** @private */
function setFieldValid(el) {
  el.classList.remove('is-invalid');
  el.classList.add('is-valid');
  const feedback = el.nextElementSibling;
  if (feedback && feedback.classList.contains('invalid-feedback')) {
    feedback.remove();
  }
}

/**
 * Réinitialise les états de validation d'un formulaire
 * @param {string|HTMLFormElement} formId
 */
function resetFormValidation(formId) {
  const form = typeof formId === 'string' ? document.getElementById(formId) : formId;
  if (!form) return;
  form.querySelectorAll('.is-invalid, .is-valid').forEach(el => {
    el.classList.remove('is-invalid', 'is-valid');
  });
  form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
}

/* ============================================================
   14. COLLECTE DES DONNÉES DE FORMULAIRE
   ============================================================ */

/**
 * Collecte les valeurs d'un formulaire en objet
 * @param {string|HTMLFormElement} formId
 * @returns {object}
 */
function getFormData(formId) {
  const form = typeof formId === 'string' ? document.getElementById(formId) : formId;
  if (!form) return {};

  const data = {};
  new FormData(form).forEach((value, key) => {
    if (data[key] !== undefined) {
      // Champ multiple → tableau
      if (!Array.isArray(data[key])) data[key] = [data[key]];
      data[key].push(value);
    } else {
      data[key] = value;
    }
  });
  return data;
}

/* ============================================================
   15. REMPLISSAGE FORMULAIRE
   ============================================================ */

/**
 * Remplit un formulaire avec un objet de données
 * @param {string|HTMLFormElement} formId
 * @param {object} data
 */
function fillForm(formId, data) {
  const form = typeof formId === 'string' ? document.getElementById(formId) : formId;
  if (!form || !data) return;

  Object.entries(data).forEach(([key, value]) => {
    const el = form.querySelector(`[name="${key}"]`);
    if (!el) return;
    if (el.type === 'checkbox') {
      el.checked = Boolean(value);
    } else if (el.type === 'radio') {
      const radios = form.querySelectorAll(`[name="${key}"]`);
      radios.forEach(r => { r.checked = r.value === String(value); });
    } else {
      el.value = value ?? '';
    }
  });
}

/* ============================================================
   16. INITIALISATION GLOBALE
   ============================================================ */

/** Initialise les composants globaux au chargement */
document.addEventListener('DOMContentLoaded', () => {
  initModalCloseButtons();

  // Initialiser la langue depuis localStorage
  const lang = localStorage.getItem('omutass_lang') || 'fr';
  setLanguage(lang);
});
