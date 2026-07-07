/**
 * OMUTASS — Module Cotisations
 * Gestion des cotisations, paiements, retardataires et pénalités
 * Version 1.0.0
 */

/**
 * Charge les cotisations d'une organisation
 * @param {string} orgCode
 * @returns {Promise<Array>}
 */
async function loadCotisations(orgCode) {
  try {
    const resp = await api.get('/cotisations', { organisation: orgCode || '' });
    return resp?.data?.items || resp?.data || [];
  } catch (err) {
    console.error('[Cotisations] Erreur :', err);
    return [];
  }
}

/**
 * Charge et affiche une cotisation avec barre de progression
 * @param {string} code - Code de la cotisation
 * @param {string} containerId - ID du conteneur
 */
async function loadCotisationWithProgress(code, containerId) {
  const container = document.getElementById(containerId);
  if (!container) return;

  try {
    const resp = await api.get(`/cotisations/${code}`);
    const c    = resp?.data;
    if (!c) return;

    const pct   = c.montant_attendu > 0 ? Math.min(100, Math.round((c.montant_collecte / c.montant_attendu) * 100)) : 0;
    const color = pct >= 80 ? 'success' : pct >= 50 ? 'warning' : 'danger';

    container.innerHTML = `
      <div class="flex-between mb-2">
        <span class="text-sm fw-medium">${c.libelle || 'Cotisation'}</span>
        <span class="text-sm text-muted">${pct}%</span>
      </div>
      <div class="progress-track">
        <div class="progress-fill ${color}" style="width:${pct}%"></div>
      </div>
      <div class="d-flex justify-between mt-1">
        <span class="text-xs text-muted">${formatCurrency(c.montant_collecte,'XOF')} collectés</span>
        <span class="text-xs text-muted">/ ${formatCurrency(c.montant_attendu,'XOF')}</span>
      </div>
    `;
  } catch {}
}

/**
 * Affiche le formulaire de nouvelle cotisation
 */
function showCotisationForm() {
  const form = document.getElementById('cotisationForm');
  if (form) {
    form.reset();
    // Définir la date début à aujourd'hui
    const dateEl = form.querySelector('[name="date_debut"]');
    if (dateEl) dateEl.value = new Date().toISOString().split('T')[0];
  }
  showModal('modalNewCotisation');
}

/**
 * Enregistre une cotisation
 * @param {object} data
 * @returns {Promise<object>}
 */
async function saveCotisation(data) {
  return await api.post('/cotisations', data);
}

/**
 * Charge les paiements d'une cotisation
 * @param {string} codeCotisation
 * @returns {Promise<Array>}
 */
async function loadPaiements(codeCotisation) {
  if (!codeCotisation) return [];
  try {
    const resp = await api.get(`/cotisations/${codeCotisation}/paiements`);
    return resp?.data || [];
  } catch { return []; }
}

/**
 * Enregistre un paiement de cotisation
 * @param {string} codeCot   - Code de la cotisation
 * @param {object} data      - { membre_code, montant, mode_paiement, date_paiement, reference }
 * @returns {Promise<object>}
 */
async function enregistrerPaiement(codeCot, data) {
  const resp = await api.post(`/cotisations/${codeCot}/paiements`, data);
  return resp;
}

/**
 * Charge les retardataires d'une cotisation
 * @param {string} codeCot
 * @returns {Promise<Array>}
 */
async function loadRetardataires(codeCot) {
  if (!codeCot) return [];
  try {
    const resp = await api.get(`/cotisations/${codeCot}/retardataires`);
    return resp?.data || [];
  } catch { return []; }
}

/**
 * Envoie un rappel à un membre en retard
 * @param {string} codeMembre
 * @param {string} codeCot
 * @returns {Promise<object>}
 */
async function envoyerRappel(codeMembre, codeCot) {
  return await api.post(`/cotisations/${codeCot}/rappels`, { membre_code: codeMembre });
}

/**
 * Applique une pénalité de retard
 * @param {string} codeMembre
 * @param {string} codeCot
 * @param {number} montant
 * @returns {Promise<object>}
 */
async function appliquerPenalite(codeMembre, codeCot, montant) {
  return await api.post(`/cotisations/${codeCot}/penalites`, {
    membre_code: codeMembre,
    montant: parseFloat(montant)
  });
}

/**
 * Génère le HTML d'une cotisation avec sa barre de progression
 * @param {object} cotisation
 * @returns {string} HTML
 */
function renderCotisationCard(cotisation) {
  const c     = cotisation;
  const pct   = c.montant_attendu > 0 ? Math.min(100, Math.round((c.montant_collecte / c.montant_attendu) * 100)) : 0;
  const color = pct >= 80 ? 'success' : pct >= 50 ? 'warning' : 'danger';

  const badgeMap = {
    ouvert:     'badge-primary',
    ferme:      'badge-secondary',
    en_attente: 'badge-warning',
    archive:    'badge-secondary'
  };

  return `
    <div class="card mb-4">
      <div class="card-header">
        <div>
          <h4 class="card-title">${c.libelle || c.nom}</h4>
          <div class="d-flex gap-3 mt-1">
            <span class="badge ${badgeMap[c.statut]||'badge-primary'}">${c.statut || 'ouvert'}</span>
            <span class="text-sm text-muted">${c.frequence || '—'}</span>
            <span class="text-sm text-muted">Échéance : ${formatDate(c.date_echeance)}</span>
          </div>
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-sm btn-outline-primary" onclick="openPaiement('${c.code}','${c.libelle||c.nom}',${c.montant||0})">💵 Paiement</button>
          <button class="btn btn-sm btn-outline-warning" onclick="voirRetardataires('${c.code}')">⚠️ Retards</button>
        </div>
      </div>
      <div class="card-body">
        <div class="d-flex gap-4 mb-4">
          <div style="text-align:center;flex:1">
            <div class="fw-bold" style="font-size:1.4rem">${formatCurrency(c.montant_collecte||0,'XOF')}</div>
            <div class="text-xs text-muted">Collecté</div>
          </div>
          <div style="text-align:center;flex:1">
            <div class="fw-bold" style="font-size:1.4rem">${formatCurrency(c.montant_attendu||0,'XOF')}</div>
            <div class="text-xs text-muted">Attendu</div>
          </div>
          <div style="text-align:center;flex:1">
            <div class="fw-bold text-success" style="font-size:1.4rem">${c.nb_payes||0}</div>
            <div class="text-xs text-muted">Payés</div>
          </div>
          <div style="text-align:center;flex:1">
            <div class="fw-bold text-danger" style="font-size:1.4rem">${c.nb_retards||0}</div>
            <div class="text-xs text-muted">Retards</div>
          </div>
        </div>
        <div class="progress-bar-wrap">
          <div class="progress-label">
            <span class="fw-medium">${pct}% collecté</span>
            <span>${formatCurrency((c.montant_attendu||0) - (c.montant_collecte||0), 'XOF')} restant</span>
          </div>
          <div class="progress-track" style="height:12px">
            <div class="progress-fill ${color}" style="width:${pct}%"></div>
          </div>
        </div>
      </div>
    </div>
  `;
}
