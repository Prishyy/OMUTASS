/**
 * OMUTASS — Module Décaissements
 * Gestion des demandes de décaissement, validation et effectuation
 * Version 1.0.0
 */

/**
 * Charge les décaissements d'une organisation par statut
 * @param {string} orgCode
 * @param {string} statut - 'en_attente' | 'valide' | 'rejete' | 'effectue' | '' (tous)
 * @param {number} page
 * @returns {Promise<object>}
 */
async function loadDecaissements(orgCode, statut, page) {
  page = page || 1;
  try {
    const resp = await api.get('/decaissements', {
      organisation: orgCode || '',
      statut: statut || '',
      page,
      per_page: 15
    });
    return resp?.data || { items: [], pagination: { current_page: 1, total_pages: 1, total: 0 } };
  } catch (err) {
    console.error('[Décaissements] Erreur :', err);
    return { items: [], pagination: { current_page: 1, total_pages: 1, total: 0 } };
  }
}

/**
 * Charge le détail d'un décaissement
 * @param {string} code
 * @returns {Promise<object|null>}
 */
async function loadDecaissement(code) {
  if (!code) return null;
  try {
    const resp = await api.get(`/decaissements/${code}`);
    return resp?.success ? resp.data : null;
  } catch { return null; }
}

/**
 * Affiche le formulaire de demande de décaissement
 * @param {string} orgCode - Code de l'organisation
 */
async function showDemandeForm(orgCode) {
  const form = document.getElementById('demandeForm');
  if (form) {
    form.reset();
    if (orgCode && form.querySelector('[name="organisation_code"]')) {
      form.querySelector('[name="organisation_code"]').value = orgCode;
    }
  }
  showModal('modalDemande');
}

/**
 * Soumet une demande de décaissement
 * @param {object} data
 * @returns {Promise<object>}
 */
async function saveDemandeDecaissement(data) {
  return await api.post('/decaissements', data);
}

/**
 * Valide ou rejette un décaissement
 * @param {string} code
 * @param {string} decision - 'valide' | 'rejete'
 * @param {string} obs      - Observation
 * @returns {Promise<object>}
 */
async function validerDecaissement(code, decision, obs) {
  return await api.put(`/decaissements/${code}/valider`, {
    decision,
    observation: obs || ''
  });
}

/**
 * Marque un décaissement comme effectué
 * @param {string} code
 * @param {object} data - { mode_paiement, reference, date_execution }
 * @returns {Promise<object>}
 */
async function effectuerDecaissement(code, data) {
  return await api.put(`/decaissements/${code}/effectuer`, data);
}

/**
 * Upload le justificatif d'un décaissement
 * @param {string} codeDecaissement
 * @param {File}   file
 * @returns {Promise<object>}
 */
async function uploadJustificatif(codeDecaissement, file) {
  const formData = new FormData();
  formData.append('justificatif', file);
  return await api.upload(`/decaissements/${codeDecaissement}/justificatif`, formData);
}

/**
 * Génère le HTML d'une ligne de décaissement dans un tableau
 * @param {object} d - Données du décaissement
 * @returns {string} HTML
 */
function renderDecaissementRow(d) {
  const badgeMap = {
    en_attente: 'badge-warning',
    valide:     'badge-success',
    rejete:     'badge-danger',
    effectue:   'badge-info'
  };
  const labelMap = {
    en_attente: 'En attente',
    valide:     'Validé',
    rejete:     'Rejeté',
    effectue:   'Effectué'
  };

  return `
    <tr>
      <td>
        <div class="fw-medium">${d.objet || '—'}</div>
        ${d.justification ? `<div class="text-xs text-muted text-truncate" style="max-width:200px">${d.justification}</div>` : ''}
      </td>
      <td class="text-sm">${d.beneficiaire_prenom || ''} ${d.beneficiaire_nom || d.beneficiaire || '—'}</td>
      <td class="text-sm">${d.type_libelle || d.type_decaissement || '—'}</td>
      <td class="fw-medium">${formatCurrency(d.montant, 'XOF')}</td>
      <td class="text-sm text-muted">${formatDate(d.date_demande)}</td>
      <td><span class="badge ${badgeMap[d.statut] || 'badge-secondary'}">${labelMap[d.statut] || d.statut || '—'}</span></td>
      <td class="actions-col">
        <div class="d-flex gap-1 justify-end">
          <button class="btn btn-sm btn-outline-secondary btn-icon" title="Voir" onclick="voirDetail('${d.code}')">👁️</button>
          ${d.statut === 'en_attente' ? `
            <button class="btn btn-sm btn-success btn-icon" title="Valider/Rejeter" onclick="ouvrirValidation('${d.code}','${(d.objet||'').replace(/'/g,"\\'")}',${d.montant})">✅</button>
          ` : ''}
          ${d.statut === 'valide' ? `
            <button class="btn btn-sm btn-primary btn-icon" title="Effectuer" onclick="ouvrirEffectuer('${d.code}')">💳</button>
          ` : ''}
          ${d.justificatif ? `
            <button class="btn btn-sm btn-outline-primary btn-icon" title="Justificatif" onclick="voirJustificatif('${d.code}')">📎</button>
          ` : ''}
        </div>
      </td>
    </tr>
  `;
}

/**
 * Génère un résumé textuel du statut des décaissements
 * @param {object} stats - { en_attente, valide, rejete, effectue, total }
 * @returns {string} HTML
 */
function renderDecaissementStats(stats) {
  const items = [
    { label: 'En attente', count: stats.en_attente || 0, color: 'orange' },
    { label: 'Validés',    count: stats.valide     || 0, color: 'green' },
    { label: 'Effectués',  count: stats.effectue   || 0, color: 'blue' },
    { label: 'Rejetés',    count: stats.rejete     || 0, color: 'red' },
  ];

  return `
    <div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
      ${items.map(s => `
        <div class="kpi-card ${s.color}" style="padding:16px">
          <div class="kpi-body">
            <div class="kpi-label" style="font-size:11px">${s.label}</div>
            <div class="kpi-value" style="font-size:1.5rem">${s.count}</div>
          </div>
        </div>
      `).join('')}
    </div>
  `;
}
