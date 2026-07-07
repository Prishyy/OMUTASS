/**
 * OMUTASS — Module Organisations
 * Gestion des organisations (liste, détail, CRUD, validation)
 * Version 1.0.0
 */

/**
 * Charge la liste des organisations
 * @param {object} filters - { search, pays, type, categorie, statut }
 * @param {number} page
 * @returns {Promise<object>} - { items, pagination }
 */
async function loadOrganisations(filters, page) {
  filters = filters || {};
  page    = page || 1;
  try {
    const resp = await api.get('/organisations', { ...filters, page, per_page: 15 });
    return resp?.data || { items: [], pagination: { current_page: 1, total_pages: 1, total: 0 } };
  } catch (err) {
    console.error('[Organisations] Erreur chargement :', err);
    return { items: [], pagination: { current_page: 1, total_pages: 1, total: 0 } };
  }
}

/**
 * Charge le détail d'une organisation
 * @param {string} code
 * @returns {Promise<object|null>}
 */
async function loadOrganisation(code) {
  if (!code) return null;
  try {
    const resp = await api.get(`/organisations/${code}`);
    return resp?.success ? resp.data : null;
  } catch { return null; }
}

/**
 * Affiche le formulaire de création/édition dans une modal
 * @param {string|null} code - Code si édition, null si création
 */
async function showOrganisationForm(code) {
  const form = document.getElementById('orgForm');
  if (!form) return;

  form.reset();
  document.getElementById('orgCode').value = code || '';

  const titleEl = document.getElementById('modalOrgTitle');
  if (titleEl) titleEl.textContent = code ? '✏️ Modifier l\'organisation' : '➕ Nouvelle organisation';

  if (code) {
    const data = await loadOrganisation(code);
    if (data) fillForm('orgForm', data);
  }

  showModal('modalOrg');
}

/**
 * Enregistre une organisation (création ou modification)
 * @param {object} data - Données du formulaire
 * @returns {Promise<object>}
 */
async function saveOrganisation(data) {
  const code = data.code;
  if (code) {
    return await api.put(`/organisations/${code}`, data);
  } else {
    return await api.post('/organisations', data);
  }
}

/**
 * Valide ou rejette une organisation
 * @param {string} code
 * @param {string} decision - 'valider' | 'rejeter'
 * @param {string} obs      - Observation/motif
 * @returns {Promise<object>}
 */
async function validateOrganisation(code, decision, obs) {
  return await api.put(`/organisations/${code}/statut`, {
    statut: decision,
    observation: obs || ''
  });
}

/**
 * Charge les données de référence (types, catégories, secteurs) dans des selects
 * @param {object} selects - { type: 'elementId', categorie: 'elementId', secteur: 'elementId' }
 */
async function loadReference(selects) {
  selects = selects || {};

  const loadSelect = async (type, elementId) => {
    const el = document.getElementById(elementId);
    if (!el) return;
    try {
      const resp = await api.get(`/reference/${type}`);
      const items = resp?.data || [];
      el.innerHTML = `<option value="">— Choisir —</option>` +
        items.map(i => `<option value="${i.code}">${i.libelle}</option>`).join('');
    } catch { /* Silencieux */ }
  };

  const promises = [];
  if (selects.type)      promises.push(loadSelect('types_organisation', selects.type));
  if (selects.categorie) promises.push(loadSelect('categories_organisation', selects.categorie));
  if (selects.secteur)   promises.push(loadSelect('secteurs', selects.secteur));
  if (selects.pays)      promises.push(loadSelect('pays', selects.pays));

  await Promise.allSettled(promises);
}

/**
 * Charge les selects géographiques en cascade :
 * Pays → Région → Département → Commune → Ville → Quartier
 *
 * @param {object} config - Configuration des selects
 * @param {string} config.pays      - ID select pays
 * @param {string} config.region    - ID select région
 * @param {string} config.dept      - ID select département (optionnel)
 * @param {string} config.commune   - ID select commune (optionnel)
 * @param {string} config.ville     - ID input ville (optionnel)
 * @param {string} config.quartier  - ID input quartier (optionnel)
 */
function loadAddressCascade(config) {
  config = config || {};

  // Pays → Région
  const paysEl = config.pays ? document.getElementById(config.pays) : null;
  if (paysEl) {
    paysEl.addEventListener('change', async () => {
      const paysCode = paysEl.value;
      if (config.region) {
        const regionEl = document.getElementById(config.region);
        if (regionEl) {
          regionEl.innerHTML = '<option value="">— Chargement... —</option>';
          if (!paysCode) {
            regionEl.innerHTML = '<option value="">— Choisir un pays d\'abord —</option>';
            return;
          }
          try {
            const resp = await api.get('/reference/regions', { pays: paysCode });
            const regions = resp?.data || [];
            regionEl.innerHTML = `<option value="">— Sélectionner —</option>` +
              regions.map(r => `<option value="${r.code}">${r.libelle}</option>`).join('');
          } catch {
            regionEl.innerHTML = '<option value="">— Erreur de chargement —</option>';
          }
        }
      }
      // Reset les selects suivants
      ['dept', 'commune'].forEach(key => {
        const el = config[key] ? document.getElementById(config[key]) : null;
        if (el) el.innerHTML = '<option value="">— Choisir d\'abord la région —</option>';
      });
    });
  }

  // Région → Département
  const regionEl = config.region ? document.getElementById(config.region) : null;
  if (regionEl && config.dept) {
    regionEl.addEventListener('change', async () => {
      const regionCode = regionEl.value;
      const deptEl     = document.getElementById(config.dept);
      if (!deptEl) return;
      deptEl.innerHTML = '<option value="">— Chargement... —</option>';
      if (!regionCode) { deptEl.innerHTML = '<option value="">— Choisir une région d\'abord —</option>'; return; }
      try {
        const resp = await api.get('/reference/departements', { region: regionCode });
        const depts = resp?.data || [];
        deptEl.innerHTML = `<option value="">— Sélectionner —</option>` +
          depts.map(d => `<option value="${d.code}">${d.libelle}</option>`).join('');
      } catch { deptEl.innerHTML = '<option value="">— Erreur —</option>'; }
    });
  }

  // Département → Commune
  const deptEl = config.dept ? document.getElementById(config.dept) : null;
  if (deptEl && config.commune) {
    deptEl.addEventListener('change', async () => {
      const deptCode   = deptEl.value;
      const communeEl  = document.getElementById(config.commune);
      if (!communeEl) return;
      communeEl.innerHTML = '<option value="">— Chargement... —</option>';
      if (!deptCode) { communeEl.innerHTML = '<option value="">— Choisir un département d\'abord —</option>'; return; }
      try {
        const resp = await api.get('/reference/communes', { departement: deptCode });
        const communes = resp?.data || [];
        communeEl.innerHTML = `<option value="">— Sélectionner —</option>` +
          communes.map(c => `<option value="${c.code}">${c.libelle}</option>`).join('');
      } catch { communeEl.innerHTML = '<option value="">— Erreur —</option>'; }
    });
  }
}

/**
 * Construit le badge de statut pour une organisation
 * @param {string} statut
 * @returns {string} - HTML
 */
function getOrgStatutBadge(statut) {
  const map = {
    actif:      { class: 'badge-success',   label: 'Actif' },
    inactif:    { class: 'badge-secondary', label: 'Inactif' },
    en_attente: { class: 'badge-warning',   label: 'En attente' },
    valide:     { class: 'badge-success',   label: 'Validé' },
    rejete:     { class: 'badge-danger',    label: 'Rejeté' },
    suspendu:   { class: 'badge-warning',   label: 'Suspendu' },
  };
  const item = map[statut] || { class: 'badge-secondary', label: statut || '—' };
  return `<span class="badge ${item.class}">${item.label}</span>`;
}
