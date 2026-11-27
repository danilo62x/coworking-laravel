import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCompact,
  formatNumber,
  formatDate,
  formatDateTime,
  formatTime,
  fromNow,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;
Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const CW = window.CW || {};

// Curated Unsplash sets (IDs verificados). Determinístico por seed.
const CW_PEOPLE = ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'];
function cwImgHash(s) { s = String(s); let h = 0; for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
function cwUnsplash(id, w, h) { return `https://images.unsplash.com/photo-${id}?w=${w}&h=${h}&fit=crop&q=70&auto=format`; }
function cwMemberAv(seed) { return cwUnsplash(CW_PEOPLE[cwImgHash('cw-mb-' + seed) % CW_PEOPLE.length], 120, 120); }

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
function touchLang() {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
}
Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  touchLang();
  return formatNumber(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return formatDate(iso, i18n.lang);
});
Alpine.magic('dateTime', () => (iso) => {
  touchLang();
  return formatDateTime(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  touchLang();
  return formatTime(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  touchLang();
  return fromNow(iso, i18n.lang);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});

// ─── UI store — key: cw-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('cw-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('cw-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: cw-auth ───────────────────────────────────────────────
// Mirrors coworking/react stores/auth.ts (demo gestor@coworking.com / demo123).
Alpine.store('auth', {
  user: load('cw-auth', { user: null }).user ?? null,

  init() {
    if (CW.user && !this.user) {
      this.user = CW.user;
    }
    Alpine.effect(() => {
      this.user;
      save('cw-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Booking draft store — key: cw-booking ───────────────────────────────────
// Mirrors coworking/react stores/booking.ts. Steps:
//   0 date+time → 1 your data → 2 confirmation
const EMPTY_CONTACT = { name: '', email: '', phone: '', company: '', notes: '' };
const savedBooking = load('cw-booking', {});
Alpine.store('booking', {
  step: savedBooking.step ?? 0,
  spaceId: savedBooking.spaceId ?? null,
  date: savedBooking.date ?? null,
  startTime: savedBooking.startTime ?? null,
  duration: savedBooking.duration ?? 1,
  contact: savedBooking.contact ?? { ...EMPTY_CONTACT },

  init() {
    Alpine.effect(() => {
      this.step;
      this.spaceId;
      this.date;
      this.startTime;
      this.duration;
      this.contact;
      save('cw-booking', {
        step: this.step,
        spaceId: this.spaceId,
        date: this.date,
        startTime: this.startTime,
        duration: this.duration,
        contact: this.contact,
      });
    });
  },
  setStep(step) {
    this.step = step;
  },
  next() {
    this.step = Math.min(this.step + 1, 2);
  },
  back() {
    this.step = Math.max(this.step - 1, 0);
  },
  setSpace(id) {
    const changed = this.spaceId !== id;
    this.spaceId = id;
    if (changed) {
      this.date = null;
      this.startTime = null;
      this.step = 0;
    }
  },
  setDate(date) {
    this.date = date;
    this.startTime = null;
  },
  setStartTime(time) {
    this.startTime = time;
  },
  setDuration(hours) {
    this.duration = Math.max(1, hours);
  },
  setContact(patch) {
    this.contact = { ...this.contact, ...patch };
  },
  reset() {
    this.step = 0;
    this.spaceId = null;
    this.date = null;
    this.startTime = null;
    this.duration = 1;
    this.contact = { ...EMPTY_CONTACT };
  },
});

// ─── Space data store — key: cw-space ────────────────────────────────────────
// Mirrors coworking/react stores/space.ts: spaces / reservations / members /
// plans / invoices with the same add/update/setStatus/checkIn logic + filters.
let seq = 9000;
const nextId = () => ++seq;

const EMPTY_RES_FILTERS = { spaceId: 'all', status: 'all', from: '', to: '', query: '' };
const EMPTY_MEMBER_FILTERS = { planId: 'all', status: 'all', query: '' };

const savedSpace = load('cw-space', {});
Alpine.store('space', {
  spaces: savedSpace.spaces ?? (CW.spaces || []),
  reservations: savedSpace.reservations ?? (CW.reservations || []),
  members: savedSpace.members ?? (CW.members || []),
  plans: savedSpace.plans ?? (CW.plans || []),
  invoices: savedSpace.invoices ?? (CW.invoices || []),
  reservationFilters: savedSpace.reservationFilters ?? { ...EMPTY_RES_FILTERS },
  memberFilters: savedSpace.memberFilters ?? { ...EMPTY_MEMBER_FILTERS },

  init() {
    Alpine.effect(() => {
      this.spaces.length;
      this.reservations.length;
      this.members.length;
      this.plans.length;
      this.invoices.length;
      this.reservationFilters;
      this.memberFilters;
      save('cw-space', {
        spaces: this.spaces,
        reservations: this.reservations,
        members: this.members,
        plans: this.plans,
        invoices: this.invoices,
        reservationFilters: this.reservationFilters,
        memberFilters: this.memberFilters,
      });
    });
  },

  // ── Reservations ──
  createReservation(r) {
    const id = nextId();
    const reservation = { ...r, id };
    this.reservations.unshift(reservation);
    return reservation;
  },
  updateReservation(id, patch) {
    const r = this.reservations.find((x) => x.id === id);
    if (r) Object.assign(r, patch);
  },
  setReservationStatus(id, status) {
    const r = this.reservations.find((x) => x.id === id);
    if (!r) return;
    r.status = status;
    if (status === 'em-uso' || status === 'concluida') r.checkedIn = true;
    // Reflect on the floor map.
    const mapStatus = status === 'em-uso' ? 'ocupado' : status === 'confirmada' ? 'reservado' : 'livre';
    this.setSpaceStatus(r.spaceId, mapStatus);
  },
  checkIn(id) {
    const r = this.reservations.find((x) => x.id === id);
    if (!r) return;
    r.checkedIn = true;
    r.status = 'em-uso';
    this.setSpaceStatus(r.spaceId, 'ocupado');
  },
  setReservationFilters(patch) {
    this.reservationFilters = { ...this.reservationFilters, ...patch };
  },

  // ── Spaces ──
  setSpaceStatus(id, status) {
    const s = this.spaces.find((x) => x.id === id);
    if (s) s.status = status;
  },

  // ── Members ──
  addMember(m) {
    const id = nextId();
    const member = {
      ...m,
      id,
      avatar: m.avatar ?? cwMemberAv(id),
      since: new Date().toISOString().slice(0, 10),
    };
    this.members.unshift(member);
    return member;
  },
  updateMember(id, patch) {
    const m = this.members.find((x) => x.id === id);
    if (m) Object.assign(m, patch);
  },
  setMemberFilters(patch) {
    this.memberFilters = { ...this.memberFilters, ...patch };
  },

  // ── Plans ──
  addPlan(p) {
    const id = nextId();
    const plan = { ...p, id };
    this.plans.push(plan);
    return plan;
  },
  updatePlan(id, patch) {
    const p = this.plans.find((x) => x.id === id);
    if (p) Object.assign(p, patch);
  },

  // ── Lookups (mirror coworking/react data/query.ts) ──
  spaceById(id) {
    if (id == null) return null;
    return this.spaces.find((s) => s.id === id) || null;
  },
  spaceBySlug(slug) {
    return this.spaces.find((s) => s.slug === slug) || null;
  },
  memberById(id) {
    if (id == null) return null;
    return this.members.find((m) => m.id === id) || null;
  },
  planById(id) {
    if (id == null) return null;
    return this.plans.find((p) => p.id === id) || null;
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
// Mirror coworking/react src/data/{query,mock}.ts pure functions + lib/format.ts.

const SPACE_TYPES_ORDER = ['mesa-flex', 'mesa-fixa', 'sala-reuniao', 'sala-privativa', 'auditorio'];
const SPACE_STATUSES = ['livre', 'ocupado', 'reservado', 'manutencao'];
const RESERVATION_STATUSES = ['confirmada', 'em-uso', 'concluida', 'cancelada'];
const MEMBER_STATUSES = ['ativo', 'inadimplente', 'pausado'];
const PLAN_TIERS = ['day-pass', 'flex', 'fixo', 'dedicado'];

function ymd(d) {
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}
function dateFromYmd(key) {
  const [y, m, d] = key.split('-').map(Number);
  return new Date(y, m - 1, d);
}

function spacesByType(list, type) {
  return type === 'all' ? list : list.filter((s) => s.type === type);
}
function spacesByStatus(list, status) {
  return status === 'all' ? list : list.filter((s) => s.status === status);
}
function statusCounts(list) {
  const out = { livre: 0, ocupado: 0, reservado: 0, manutencao: 0 };
  for (const s of list) out[s.status]++;
  return out;
}
function countByType(list) {
  const counts = new Map();
  for (const s of list) counts.set(s.type, (counts.get(s.type) ?? 0) + 1);
  return SPACE_TYPES_ORDER.map((type) => ({ type, count: counts.get(type) ?? 0 })).filter((x) => x.count > 0);
}

function filterReservations(list, filters, spaces, members) {
  const q = (filters.query || '').trim().toLowerCase();
  return list.filter((r) => {
    if (filters.spaceId && filters.spaceId !== 'all' && r.spaceId !== Number(filters.spaceId)) return false;
    if (filters.status && filters.status !== 'all' && r.status !== filters.status) return false;
    const day = r.start.slice(0, 10);
    if (filters.from && day < filters.from) return false;
    if (filters.to && day > filters.to) return false;
    if (q) {
      const space = spaces.find((s) => s.id === r.spaceId);
      const member = members.find((m) => m.id === r.memberId);
      const hay = `${space?.name ?? ''} ${member?.name ?? ''} ${member?.company ?? ''}`.toLowerCase();
      if (!hay.includes(q)) return false;
    }
    return true;
  });
}

function paginate(list, page, pageSize) {
  const total = list.length;
  const pageCount = Math.max(1, Math.ceil(total / pageSize));
  const safe = Math.min(Math.max(1, page), pageCount);
  const start = (safe - 1) * pageSize;
  return { rows: list.slice(start, start + pageSize), total, page: safe, pageCount };
}

function reservationsForDay(list, dayKey) {
  return list
    .filter((r) => r.start.slice(0, 10) === dayKey && r.status !== 'cancelada')
    .sort((a, b) => +new Date(a.start) - +new Date(b.start));
}
function todayReservations(list) {
  return reservationsForDay(list, ymd(new Date()));
}
function reservationsForSpace(list, spaceId) {
  return list.filter((r) => r.spaceId === spaceId).sort((a, b) => +new Date(b.start) - +new Date(a.start));
}
function reservationsForMember(list, memberId) {
  return list.filter((r) => r.memberId === memberId).sort((a, b) => +new Date(b.start) - +new Date(a.start));
}

function filterMembers(list, filters) {
  const q = (filters.query || '').trim().toLowerCase();
  return list.filter((m) => {
    if (filters.planId && filters.planId !== 'all' && m.planId !== Number(filters.planId)) return false;
    if (filters.status && filters.status !== 'all' && m.status !== filters.status) return false;
    if (q && !`${m.name} ${m.company} ${m.email}`.toLowerCase().includes(q)) return false;
    return true;
  });
}

function invoicesForMember(list, memberId) {
  return list.filter((i) => i.memberId === memberId).sort((a, b) => (a.dueDate < b.dueDate ? 1 : -1));
}
function invoiceTotals(list) {
  let paid = 0;
  let pending = 0;
  let overdue = 0;
  for (const i of list) {
    if (i.status === 'paga') paid += i.amount;
    else if (i.status === 'pendente') pending += i.amount;
    else overdue += i.amount;
  }
  return { paid, pending, overdue };
}

function computeMetrics(spaces, reservations, members, invoices) {
  const occupied = spaces.filter((s) => s.status === 'ocupado' || s.status === 'reservado').length;
  const occupancy = spaces.length > 0 ? Math.round((occupied / spaces.length) * 100) : 0;
  const activeMembers = members.filter((m) => m.status === 'ativo').length;
  const todayKey = ymd(new Date());
  const todayRes = reservations.filter((r) => r.start.slice(0, 10) === todayKey && r.status !== 'cancelada').length;
  const monthRef = `${new Date().getFullYear()}-${String(new Date().getMonth() + 1).padStart(2, '0')}`;
  const invoiceRevenue = invoices
    .filter((i) => i.reference === monthRef && i.status === 'paga')
    .reduce((s, i) => s + i.amount, 0);
  const bookingRevenue = reservations
    .filter((r) => r.start.slice(0, 10) === todayKey && (r.status === 'em-uso' || r.status === 'concluida'))
    .reduce((s, r) => s + r.value, 0);
  return { occupancy, activeMembers, todayReservations: todayRes, revenue: invoiceRevenue + bookingRevenue };
}

function mostUsedSpaces(reservations, spaces, limit = 5) {
  const counts = new Map();
  for (const r of reservations) {
    if (r.status === 'cancelada') continue;
    counts.set(r.spaceId, (counts.get(r.spaceId) ?? 0) + 1);
  }
  return [...counts.entries()]
    .map(([id, count]) => ({ space: spaces.find((s) => s.id === id), count }))
    .filter((x) => x.space)
    .sort((a, b) => b.count - a.count)
    .slice(0, limit);
}

function hoursBetween(startIso, endIso) {
  return Math.max(1, Math.round((+new Date(endIso) - +new Date(startIso)) / 3_600_000));
}

window.cwHelpers = {
  SPACE_TYPES_ORDER,
  SPACE_STATUSES,
  RESERVATION_STATUSES,
  MEMBER_STATUSES,
  PLAN_TIERS,
  ymd,
  dateFromYmd,
  spacesByType,
  spacesByStatus,
  statusCounts,
  countByType,
  filterReservations,
  paginate,
  reservationsForDay,
  todayReservations,
  reservationsForSpace,
  reservationsForMember,
  filterMembers,
  invoicesForMember,
  invoiceTotals,
  computeMetrics,
  mostUsedSpaces,
  hoursBetween,
  occupancySeries: () => CW.occupancySeries || { categories: [], occupancy: [], revenue: [] },
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatNumber: (v) => formatNumber(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatDateTime: (iso) => formatDateTime(iso, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
  fromNow: (iso) => fromNow(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
