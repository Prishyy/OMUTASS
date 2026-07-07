/**
 * OMUTASS — Module Dashboard
 * Gestion des tableaux de bord admin et organisation
 * Version 1.0.0
 */

/**
 * Charge le dashboard administrateur
 * @returns {Promise<object>} - Les données du dashboard
 */
async function loadAdminDashboard() {
  try {
    const resp = await api.get('/dashboard/admin');
    if (!resp?.success) throw new Error('Réponse invalide');
    return resp.data;
  } catch (err) {
    console.warn('[Dashboard] API non disponible, données demo utilisées');
    return _getDemoAdminData();
  }
}

/**
 * Charge le dashboard d'une organisation
 * @param {string} orgCode - Code de l'organisation
 * @returns {Promise<object>}
 */
async function loadOrgDashboard(orgCode) {
  if (!orgCode) return null;
  try {
    const resp = await api.get(`/dashboard/organisation/${orgCode}`);
    if (!resp?.success) throw new Error('Réponse invalide');
    return resp.data;
  } catch (err) {
    console.warn('[Dashboard] API non disponible, données demo utilisées');
    return _getDemoOrgData(orgCode);
  }
}

/**
 * Rend une KPI card dans un conteneur
 * @param {HTMLElement|string} container - Conteneur ou son ID
 * @param {object} kpi - { label, value, icon, color, trend, trendDir }
 * @returns {HTMLElement}
 */
function renderKpiCard(container, kpi) {
  const el = typeof container === 'string' ? document.getElementById(container) : container;
  if (!el) return null;

  const colors   = { blue: 'blue', green: 'green', orange: 'orange', red: 'red', info: 'info' };
  const color    = colors[kpi.color] || 'blue';
  const trendDir = kpi.trendDir || (kpi.trend?.startsWith('+') ? 'up' : 'down');

  const card = document.createElement('div');
  card.className = `kpi-card ${color}`;
  card.innerHTML = `
    <div class="kpi-icon">${kpi.icon || '📊'}</div>
    <div class="kpi-body">
      <div class="kpi-label">${kpi.label}</div>
      <div class="kpi-value">${kpi.value}</div>
      ${kpi.trend ? `
        <div class="kpi-trend ${trendDir}">
          ${trendDir === 'up' ? '↑' : '↓'} ${kpi.trend}
        </div>
      ` : ''}
    </div>
  `;

  el.appendChild(card);
  return card;
}

/**
 * Rend une grille de KPI cards
 * @param {string} containerId
 * @param {Array} kpis - Tableau d'objets KPI
 */
function renderKpiGrid(containerId, kpis) {
  const container = document.getElementById(containerId);
  if (!container) return;

  container.innerHTML = '';
  kpis.forEach(kpi => renderKpiCard(container, kpi));
}

/**
 * Rend une barre de progression CSS
 * @param {HTMLElement|string} container
 * @param {number} value - Valeur actuelle
 * @param {number} max   - Valeur maximale
 * @param {object} options - { label, unit, showPercent, color }
 */
function renderProgressBar(container, value, max, options) {
  const el = typeof container === 'string' ? document.getElementById(container) : container;
  if (!el) return;

  options = options || {};
  const pct   = max > 0 ? Math.min(100, Math.round((value / max) * 100)) : 0;
  const color = options.color || (pct >= 80 ? 'success' : pct >= 50 ? 'warning' : 'danger');
  const unit  = options.unit  || 'FCFA';

  el.innerHTML = `
    <div class="progress-bar-wrap">
      ${options.label ? `
        <div class="progress-label">
          <span>${options.label}</span>
          <span>${options.showPercent !== false ? `${pct}%` : ''}</span>
        </div>
      ` : ''}
      <div class="progress-track" style="height:${options.height || '8px'}">
        <div class="progress-fill ${color}" style="width:${pct}%"></div>
      </div>
      ${options.showValues ? `
        <div class="d-flex justify-between mt-1">
          <span class="text-xs text-muted">${formatCurrency(value, unit)}</span>
          <span class="text-xs text-muted">/ ${formatCurrency(max, unit)}</span>
        </div>
      ` : ''}
    </div>
  `;
}

/**
 * Rend un graphique à barres verticales en HTML/CSS pur
 * @param {HTMLElement|string} container
 * @param {Array} data - [{ label, value, color? }]
 * @param {object} options - { title, unit, maxHeight }
 */
function renderBarChart(container, data, options) {
  const el = typeof container === 'string' ? document.getElementById(container) : container;
  if (!el || !data?.length) return;

  options = options || {};
  const maxHeight = options.maxHeight || 160;
  const unit      = options.unit || '';
  const maxValue  = Math.max(...data.map(d => d.value || 0));

  el.innerHTML = `
    ${options.title ? `<div class="section-title mb-4">${options.title}</div>` : ''}
    <div class="bar-chart" style="height:${maxHeight + 30}px">
      ${data.map(d => {
        const heightPx = maxValue > 0 ? Math.round((d.value / maxValue) * maxHeight) : 0;
        const color    = d.color || 'var(--color-primary)';
        return `
          <div class="bar-chart-item">
            <div class="bar-chart-bar" style="height:${heightPx}px;background:${color};width:100%;max-width:60px">
              <span class="bar-value">${unit ? formatCurrency(d.value, unit) : (d.value||0).toLocaleString()}</span>
            </div>
            <div class="bar-chart-label">${d.label}</div>
          </div>
        `;
      }).join('')}
    </div>
  `;
}

/**
 * Rend un graphique à barres horizontales (pour les pays)
 * @param {HTMLElement|string} container
 * @param {Array} data - [{ label, flag, value }]
 */
function renderHorizontalBarChart(container, data) {
  const el = typeof container === 'string' ? document.getElementById(container) : container;
  if (!el || !data?.length) return;

  const maxValue = Math.max(...data.map(d => d.value || 0));

  el.innerHTML = `
    <div class="country-chart">
      ${data.map(d => `
        <div class="country-row">
          <div class="country-flag-label">
            <span>${d.flag || '🌍'}</span>
            <span class="text-sm text-truncate">${d.label}</span>
          </div>
          <div class="country-bar-track">
            <div class="country-bar-fill" style="width:${maxValue > 0 ? Math.round((d.value/maxValue)*100) : 0}%">
              ${d.value}
            </div>
          </div>
          <div class="country-count">${d.value}</div>
        </div>
      `).join('')}
    </div>
  `;
}

/**
 * Rend un mini graphique sparkline textuel
 * @param {Array} values - Tableau de nombres
 * @returns {string} - HTML
 */
function renderSparkline(values) {
  if (!values?.length) return '';
  const max = Math.max(...values);
  const min = Math.min(...values);
  const bars = ['▁', '▂', '▃', '▄', '▅', '▆', '▇', '█'];

  return values.map(v => {
    const idx = max === min ? 3 : Math.round(((v - min) / (max - min)) * (bars.length - 1));
    return bars[idx];
  }).join('');
}

/**
 * Calcule et affiche le trend (variation en %)
 * @param {number} current
 * @param {number} previous
 * @returns {{ pct: number, label: string, dir: string }}
 */
function calculateTrend(current, previous) {
  if (!previous || previous === 0) return { pct: 0, label: '—', dir: 'neutral' };
  const pct = Math.round(((current - previous) / previous) * 100);
  return {
    pct,
    label: `${pct > 0 ? '+' : ''}${pct}%`,
    dir: pct > 0 ? 'up' : pct < 0 ? 'down' : 'neutral'
  };
}

/* ============================================================
   DONNÉES DE DÉMONSTRATION
   ============================================================ */

function _getDemoAdminData() {
  return {
    kpis: {
      nb_organisations: 121,
      nb_membres: 3840,
      volume_cotisations: 45200000,
      volume_decaissements: 12500000,
      trend_organisations: '+5%',
      trend_membres: '+12%',
      trend_cotisations: '+8%',
      trend_decaissements: '-3%',
    },
    organisations_recentes: [
      { code: 'ORG001', nom: 'Association Solidarité Mali', sigle: 'ASM', type_libelle: 'Association', pays_libelle: 'Mali', pays_code: 'ML', nb_membres: 145, statut: 'actif', date_creation: '2020-03-15' },
      { code: 'ORG002', nom: 'Mutuelle des Femmes du Faso', sigle: 'MFF', type_libelle: 'Mutuelle', pays_libelle: 'Burkina Faso', pays_code: 'BF', nb_membres: 89, statut: 'actif', date_creation: '2019-07-01' },
      { code: 'ORG003', nom: 'ONG Vision Bénin', sigle: 'OVB', type_libelle: 'ONG', pays_libelle: 'Bénin', pays_code: 'BJ', nb_membres: 0, statut: 'en_attente', date_creation: '2024-05-10' },
    ],
    organisations_par_pays: [
      { pays: 'Mali', pays_code: 'ML', flag: '🇲🇱', count: 24 },
      { pays: 'Burkina Faso', pays_code: 'BF', flag: '🇧🇫', count: 18 },
      { pays: 'Bénin', pays_code: 'BJ', flag: '🇧🇯', count: 15 },
      { pays: 'Côte d\'Ivoire', pays_code: 'CI', flag: '🇨🇮', count: 22 },
      { pays: 'Nigeria', pays_code: 'NG', flag: '🇳🇬', count: 31 },
      { pays: 'Madagascar', pays_code: 'MG', flag: '🇲🇬', count: 11 },
    ],
    demandes_validation: [
      { code: 'ORG003', nom: 'ONG Vision Bénin', sigle: 'OVB', type_libelle: 'ONG', pays_libelle: 'Bénin', pays_code: 'BJ', date_creation: new Date().toISOString() },
    ],
    activites_recentes: [
      { date: new Date().toISOString(), action: 'Connexion plateforme', utilisateur: 'Super Admin', type: 'info' },
      { date: new Date(Date.now()-3600000).toISOString(), action: 'Organisation ASM validée', utilisateur: 'Admin', type: 'success' },
    ],
    alertes: [],
  };
}

function _getDemoOrgData(orgCode) {
  return {
    organisation: { code: orgCode, nom: 'Organisation Demo', type_libelle: 'Association' },
    kpis: { membres_actifs: 145, cotisations_mois: 4500000, decaissements_mois: 1200000, opportunites_actives: 3 },
    cotisations: [
      { libelle: 'Cotisation mensuelle Juillet 2024', montant_attendu: 7250000, montant_collecte: 4500000, nb_payes: 90, nb_membres: 145, date_echeance: '2024-07-31' }
    ],
    membres_recents: [
      { code: 'M001', prenom: 'Aminata', nom: 'Diallo', telephone: '+22376543210', fonction: 'Présidente', statut: 'actif', date_adhesion: '2022-01-15' },
    ],
    retardataires: [
      { prenom: 'Seydou', nom: 'Coulibaly', cotisation_libelle: 'Cotisation mensuelle', montant_du: 5000, jours_retard: 12 },
    ],
    decaissements_attente: [],
    annonces: [],
  };
}
