/* Bookworm presentation layer. PHP API and services handle authentication and persistence. */
const app = document.getElementById("app");
const baseUrl = app.dataset.baseUrl || "";
const entryUrl = app.dataset.entryUrl || `${baseUrl}/index.php`;
const routeBase = entryUrl.replace(/\/entrada\.php$/, "").replace(/\/$/, "");
const A = `${baseUrl}/presentacion/assets`;
const asset = (name) => `${A}/${name}`;
const previousCoverPaths = {
  "assets/55b5f.png":asset("books/covers/blue-sisters.png"),
  "assets/57c16.png":asset("books/covers/normal-people.png"),
  "assets/8f0c5.png":asset("books/covers/vamos-a-morir-todos.png"),
  "assets/91666.png":asset("books/covers/la-casa-de-los-espiritus.png"),
  "assets/caa4d.png":asset("books/covers/todo-lo-que-se-del-amor.png")
};
const resolveCoverPath = (path) => previousCoverPaths[path] || (path.startsWith("assets/") ? `${A}/${path.slice("assets/".length)}` : path);

let books = [];
let featured = [];
const navIcon = {
  home:asset("icons/navigation/home-light.svg"),
  catalog:asset("icons/books/open-book-light.svg"),
  books:asset("icons/books/open-book-light.svg"),
  heart:asset("icons/actions/favorite-heart-light.svg"),
  search:asset("icons/actions/search-light.svg"),
  bell:asset("icons/alerts/bell-light.svg"),
  user:asset("icons/profile/user-circle.svg"),
  personalInfo:asset("icons/profile/personal-info.svg"),
  reading:asset("icons/profile/book-open.svg"),
  settings:asset("icons/profile/settings-gear.svg"),
  signOut:asset("icons/profile/sign-out.svg")
};
const bookSpines = [
  "books/spines/gold-embossed-leather.png",
  "books/spines/olive-lily-leather.png",
  "books/spines/burgundy-rose.png",
  "books/spines/dusty-rose-victorian.png",
  "books/spines/ivory-leather.png"
];
const state = {
  page:"home", selectedBook:null, loggedIn:false, loginTarget:"home", notice:"",
  profile:{name:"Usuario",email:"",genres:[]},
  loans:[], pendingReturn:null,
  searchOpen:false, search:"", menuOpen:false,
  catalogGenre:"Todos los géneros", catalogCategory:"Todos"
};
state.page = app.dataset.page || "home";
state.loggedIn = app.dataset.authenticated === "true";
state.profile.name = app.dataset.userName || state.profile.name;
state.profile.email = app.dataset.userEmail || state.profile.email;
state.profile.registeredAt = app.dataset.userRegistered || "";
state.profile.genres = JSON.parse(app.dataset.userGenres || "[]");
state.loginTarget = new URLSearchParams(window.location.search).get("return") || "home";
const esc = (s) => String(s).replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const pageUrls = {
  home:`${routeBase}/`,
  catalog:`${routeBase}/catalogo`,
  login:`${routeBase}/inicio-sesion`,
  signup:`${routeBase}/registro`,
  loans:`${routeBase}/prestamos`,
  profile:`${routeBase}/perfil`,
  "edit-profile":`${routeBase}/perfil/editar`
};

async function apiRequest(action, data = {}) {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
  const response = await fetch(`${routeBase}/api`, {
    method:"POST",
    headers:{"Content-Type":"application/json","X-CSRF-Token":csrfToken || ""},
    body:JSON.stringify({action,...data})
  });
  let result;
  try { result = await response.json(); }
  catch { throw new Error("No pudimos cargar esta información. Recarga la página y vuelve a intentarlo."); }
  if (!response.ok) throw new Error(result.error || "No se pudo completar la operación.");
  if (result.csrfToken) document.querySelector('meta[name="csrf-token"]').content = result.csrfToken;
  return result;
}

function go(page, replace = false) {
  if (["loans","profile","edit-profile"].includes(page) && !state.loggedIn) {
    state.loginTarget = page === "loans" ? "loans" : "profile";
    page = "login";
  }
  const destination = pageUrls[page] || pageUrls.home;
  const returnQuery = ["login","signup"].includes(page) && state.loginTarget !== "home"
    ? `?return=${encodeURIComponent(state.loginTarget)}`
    : "";
  const url = destination + returnQuery;
  if (replace) history.replaceState({page}, "", url);
  else history.pushState({page}, "", url);
  state.page = page;
  state.selectedBook = null;
  state.searchOpen = false;
  state.menuOpen = false;
  state.notice = "";
  void loadPageData();
}
function notify(text) { state.notice=text; render(); }
function nav(active="") {
  const menuOpen=state.menuOpen;
  return `<header class="brand-nav" data-menu-open="${menuOpen}">
    <a class="brand" href="${pageUrls.home}" data-go="home"><img src="${asset("logos/bookworm-quill-mark-brown.png")}" alt=""><span>Bookworm</span></a>
    <button class="menu-toggle" type="button" data-action="toggle-menu" aria-label="${menuOpen?"Cerrar":"Abrir"} menú" aria-expanded="${menuOpen}" aria-controls="site-menu"><span></span><span></span><span></span></button>
    <nav id="site-menu" class="${menuOpen?"is-open":""}" aria-label="Menú principal">
      <a class="${active==="home"?"active":""}" href="${pageUrls.home}" data-go="home"><img src="${navIcon.home}" alt="">Inicio</a>
      <a class="${active==="catalog"?"active":""}" href="${pageUrls.catalog}" data-go="catalog"><img src="${navIcon.catalog}" alt="">Catálogo</a>
      <a class="${active==="loans"?"active":""}" href="${pageUrls.loans}" data-go="loans"><img src="${navIcon.books}" alt="">Mis libros</a>
      <button type="button" class="nav-search" data-action="open-search"><img src="${navIcon.search}" alt=""><span>Buscar libros…</span></button>
      ${state.loggedIn
        ? `<a class="avatar-button ${active==="profile"?"active":""}" href="${pageUrls.profile}" data-go="profile" aria-label="Perfil"><img src="${navIcon.user}" alt=""><span>Perfil</span></a>`
        : `<a class="nav-login ${active==="login"?"active":""}" href="${pageUrls.login}" data-go="login">Iniciar sesión</a>`}
    </nav>
  </header>`;
}
function siteFooter() {
  return `<footer class="site-footer">© ${new Date().getFullYear()} Bookworm. Todos los derechos reservados.</footer>`;
}
function home() {
 return `<div class="home-page">${nav("home")}
  <section class="hero">
   <img class="hero-bg" src="${asset("backgrounds/home-reading-room.png")}" alt="">
   <img class="botanical botanical-hero-top" src="${asset("illustrations/botanical-vine-transparent.png")}" alt="" aria-hidden="true">
   <img class="botanical botanical-hero-edge" src="${asset("illustrations/botanical-vine-transparent.png")}" alt="" aria-hidden="true">
   <div class="hero-copy"><span class="hero-eyebrow">BOOKWORM · BIBLIOTECA COMUNITARIA</span><h1>Una biblioteca<br>para compartir<br><em>historias</em></h1><p>Bookworm es una biblioteca digital comunitaria donde puedes añadir tus libros, pedir préstamos y descubrir historias de otros lectores.</p><a class="hero-library-link" href="${pageUrls.catalog}" data-go="catalog" aria-label="Explorar catálogo"><img src="${asset("previews/explore-library-button.png")}" alt="Explorar catálogo"></a></div>

   <a class="hero-scroll" href="#libros-destacados" aria-label="Descubrir libros destacados"><span></span></a>
  </section>
  <section class="featured-section" id="libros-destacados"><div class="section-heading"><div><h2>Libros destacados</h2><p>Descubre libros de nuestra comunidad, filtra por categorías y encuentra tu próxima lectura.</p></div><a href="${pageUrls.catalog}" data-go="catalog">Ver catálogo completo →</a></div>
   <div class="featured-grid">${featured.length?featured.map(b=>`<button class="featured-card" data-book="${esc(b.title)}" aria-label="Ver detalles de ${esc(b.title)}"><img src="${esc(b.cover)}" alt=""><span class="featured-details"><strong>${esc(b.title)}</strong><span class="featured-author">${esc(b.author)}</span><em>${esc(b.genre)}</em><span class="featured-description">${esc(b.description)}</span><span class="featured-action" aria-hidden="true">Ver más →</span></span></button>`).join(""):`<p class="empty-state">Todavía no hay libros destacados. Vuelve a consultar el catálogo en unos instantes.</p>`}</div>
  </section>
  <section class="library-section" id="biblioteca-personal"><img class="botanical botanical-library" src="${asset("illustrations/botanical-vine-transparent.png")}" alt="" aria-hidden="true"><div class="library-art"><img class="library-shelf-art" src="${asset("illustrations/library-shelf.png")}" alt="Estantería de libros de una biblioteca"><button class="library-floating-book" type="button" data-action="open-feature-book" aria-label="Abrir libro destacado"><img src="${asset("books/covers/pride-and-prejudice.png")}" alt=""><span class="book-sparkle sparkle-one">✦</span><span class="book-sparkle sparkle-two">✧</span></button></div><div class="library-copy"><span class="section-kicker">TU RINCÓN DE LECTURA</span><h2>Crea tu biblioteca personal</h2><p>Lleva un registro de los libros que estás leyendo, los que has terminado y los que quieres leer.</p><p>Ahora organiza tus lecturas y haz de Bookworm tu espacio de lectura.</p><a class="brown-button" href="${pageUrls.loans}" data-go="loans">Ver mis préstamos →</a></div></section>
  <div class="feature-book-popup" id="feature-book-popup" aria-hidden="true"><button class="feature-popup-backdrop" type="button" data-action="close-feature-book" aria-label="Cerrar libro"></button><article class="feature-popup-card" role="dialog" aria-modal="true" aria-labelledby="feature-book-title"><button class="feature-popup-close" type="button" data-action="close-feature-book" aria-label="Cerrar">×</button><div class="feature-popup-shelf"><img src="${asset("books/covers/pride-and-prejudice.png")}" alt="Portada de Orgullo y prejuicio"></div><div class="feature-popup-copy"><span class="section-kicker">UN LIBRO TE ESTÁ ESPERANDO</span><h2 id="feature-book-title">Orgullo y prejuicio</h2><p class="feature-popup-author">Jane Austen</p><p>Una historia sobre el amor, la sociedad y los prejuicios, para volver a leer una y otra vez.</p><a class="brown-button" href="${pageUrls.catalog}" data-go="catalog">Descubrir en el catálogo →</a></div></article></div>
  <div class="section-wave-divider" aria-hidden="true"><svg viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0 22 C190 90 300 18 475 42 C650 67 760 104 930 54 C1110 2 1260 25 1440 62 L1440 110 L0 110 Z" fill="#f3e5d1"/></svg></div>
  <section class="newsletter"><img class="botanical botanical-newsletter" src="${asset("illustrations/botanical-vine-transparent.png")}" alt="" aria-hidden="true"><div class="newsletter-copy"><span class="section-kicker">UNA CARTA DE NUESTRA BIBLIOTECA</span><h2>Suscríbete a nuestro boletín</h2><p>Recibe recomendaciones de lectura, novedades del catálogo y pequeñas historias de nuestra comunidad.</p><form class="newsletter-form" id="newsletter-form"><label class="sr-only" for="newsletter-email">Tu correo electrónico</label><span class="newsletter-input-wrap"><span aria-hidden="true">✉</span><input id="newsletter-email" name="email" type="email" required maxlength="254" autocomplete="email" placeholder="Tu correo electrónico"></span><button class="newsletter-submit" type="submit">Suscribirme <span aria-hidden="true">→</span></button></form><p class="newsletter-feedback" id="newsletter-feedback" aria-live="polite"></p></div><img src="${asset("illustrations/newsletter-reader.png")}" alt="Libros y una taza de té en un rincón de lectura"></section>
  </div>`;
}
function catalog() {
 const shown=books.filter(b=>(state.catalogGenre==="Todos los géneros"||b.genre===state.catalogGenre) && (state.catalogCategory==="Todos"||b.genre===state.catalogCategory) && (state.search===""||(b.title+" "+b.author).toLowerCase().includes(state.search.toLowerCase())));
 const categories=["Todos",...new Set(books.map(b=>b.genre).filter(Boolean))];
 return `<div class="catalog-page"><img class="catalog-bg" src="${asset("backgrounds/catalog-library.png")}" alt="">${nav("catalog")}
 <aside class="catalog-panel"><h1>Catálogo</h1><p>Encuentra tu próxima historia.</p><small>EXPLORAR</small>
 <div class="filter-grid">${categories.map(x=>`<button class="${state.catalogCategory===x?"selected":""}" data-category="${esc(x)}">${esc(x)}</button>`).join("")}</div>
 <small>GÉNEROS</small><div class="filter-grid">${["Ficción","Romance","Clásicos","Fantasía","Misterio","No ficción"].map(x=>`<button class="${state.catalogGenre===x?"selected":""}" data-genre="${esc(x)}">${x}</button>`).join("")}</div>
 <button class="filters-button" data-action="reset-filters">Filtros</button><p class="selection"><b>Selección actual</b><span>${esc(state.catalogCategory)}</span><span>${esc(state.catalogGenre)} <button data-action="clear-genre">×</button></span></p></aside>
 <div class="shelf-books">${shown.map((b,i)=>`<button style="--i:${i}" class="shelf-book" data-book="${esc(b.title)}"><img src="${esc(b.spine)}" alt="" aria-hidden="true"><span class="book-title-badge">${esc(b.title)}</span></button>`).join("")}</div>
 <p class="shelf-hint">${shown.length?"Acerca el cursor y extrae un libro de la estantería.":"Todavía no hay ejemplares disponibles en el catálogo."}</p></div>`;
}
function login() {
 return `<div class="auth-page login-page">${nav("login")}
 <main class="auth-stage" aria-label="Iniciar sesión en Bookworm">
  <img class="auth-spread-art" src="${asset("illustrations/bookworm-open-book-original.png")}" alt="" aria-hidden="true">
  <div class="auth-left-page">
   <span class="auth-page-kicker">EMPIEZA UNA NUEVA HISTORIA</span>
   <h2>Tu próxima aventura comienza aquí</h2>
   <a class="auth-invite-action" href="${pageUrls.signup}" data-go="signup">Crear mi cuenta <b aria-hidden="true">↗</b></a>
  </div>
  <section class="auth-right-page login-panel">
   <span class="auth-page-kicker">NOS ALEGRA VOLVER A VERTE</span>
   <h1 class="auth-page-title">Iniciar sesión</h1>
   <p class="auth-page-intro">Abre tu biblioteca y continúa donde lo dejaste.</p>
   <form id="login-form">
    <label class="form-label">Correo electrónico<input class="form-control" name="email" type="email" required autocomplete="email" placeholder="Tu correo electrónico"></label>
    <label class="form-label">Contraseña<span class="password-wrap"><input class="form-control" name="password" type="password" required autocomplete="current-password" placeholder="Tu contraseña"><button type="button" data-action="toggle-password" aria-label="Mostrar contraseña"><img src="${asset("icons/security/eye-outline.svg")}" alt=""></button></span></label>
    <p class="form-error" id="login-error" role="alert"></p>
    <button class="form-submit auth-submit" type="submit">Iniciar sesión</button>
   </form>
   <a class="back-link" href="${pageUrls.home}" data-go="home">← Volver a inicio</a>
  </section>
 </main></div>`;
}
function signup() {
 return `<div class="auth-page signup-page">${nav()}
 <main class="auth-stage signup-stage" aria-label="Crear una cuenta en Bookworm">
  <img class="auth-spread-art" src="${asset("illustrations/bookworm-open-book-original.png")}" alt="" aria-hidden="true">
  <div class="auth-left-page">
   <span class="auth-page-kicker">BOOKWORM</span>
   <h2>Las mejores historias empiezan con una página en blanco.</h2>
   <a class="auth-invite-action" href="${pageUrls.home}" data-go="home">Volver a la biblioteca <b aria-hidden="true">↗</b></a>
  </div>
  <form class="auth-right-page signup-form" id="signup-form">
   <span class="auth-page-kicker">TU HISTORIA EMPIEZA AQUÍ</span>
   <h1 class="auth-page-title">Crea tu cuenta</h1>
   <label class="form-label">Nombre<input class="form-control" name="name" required maxlength="80" autocomplete="name" placeholder="Tu nombre"></label>
   <label class="form-label">Correo electrónico<input class="form-control" name="email" type="email" required maxlength="254" autocomplete="email" placeholder="Tu correo electrónico"></label>
   <label class="form-label">Contraseña<input class="form-control" name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Crea una contraseña"></label>
   <label class="form-label">Confirmar contraseña<input class="form-control" name="confirm" type="password" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Repite tu contraseña"></label>
   <label class="terms"><input name="accepted" type="checkbox" required><span>Acepto la <u>Política de Privacidad</u> y los <u>Términos de Uso</u>.</span></label>
   <p class="form-error" id="signup-message" role="alert"></p>
   <button class="form-submit auth-submit" type="submit">Registrarse</button>
   <div class="auth-switch"><span>¿Ya tienes una cuenta?</span><a href="${pageUrls.login}" data-go="login">Inicia sesión <b aria-hidden="true">→</b></a></div>
  </form>
 </main></div>`;
}
function loans() {
 const activeLoans=state.loans.filter(loan=>loan.status==="active");
 const returnedLoans=state.loans.filter(loan=>loan.status==="returned");
 const nextLoan=activeLoans.slice().sort((first,second)=>first.dueAt.localeCompare(second.dueAt))[0];
 return `<div class="loans-page">${nav("loans")}<section class="loans-content">
 <h1>Mis préstamos</h1><p class="loans-subtitle">Tus lecturas actuales, siempre a mano.</p>
 <div class="stats"><button data-action="scroll-loans"><img src="${asset("icons/books/book-stack.svg")}" alt=""><span>Préstamos activos<b>${activeLoans.length}</b></span></button><button><img src="${asset("icons/calendar/calendar-outline.svg")}" alt=""><span>Por devolver<b>${activeLoans.length}</b></span></button><button data-action="scroll-history"><img src="${asset("icons/time/history.svg")}" alt=""><span>Historial<b>${returnedLoans.length}</b></span></button></div>
 <div class="loans-columns"><div><h2>Libros que tienes contigo</h2><div class="loan-list">${activeLoans.length?activeLoans.map(l=>`<article class="loan-card"><img class="loan-cover" src="${esc(l.cover)}" alt="Portada de ${esc(l.title)}"><div class="loan-info"><h3>${esc(l.title)}</h3><i>${esc(l.author)}</i><small>Préstamo activo</small><span class="progress-label">Progreso de lectura: <b>${esc(l.progress)}%</b></span><div class="progress"><span style="width:${l.progress}%"></span></div></div><div class="due"><img src="${asset("icons/calendar/calendar-outline.svg")}" alt=""><span>Devolver antes del</span><b>${esc(l.date)}</b></div><div class="loan-actions"><button data-return="${esc(l.id)}">Devolver</button><button data-renew="${esc(l.id)}">Renovar préstamo</button></div></article>`).join(""):"<p>No tienes préstamos activos.</p>"}</div>
 <div class="history"><h2>Préstamos anteriores</h2>${returnedLoans.length?returnedLoans.map(loan=>`<div><img class="history-cover" src="${esc(loan.cover)}" alt="Portada de ${esc(loan.title)}"><div class="history-book"><strong>${esc(loan.title)}</strong><i>${esc(loan.author)}</i></div><div class="history-date"><img src="${asset("icons/status/check-circle-olive.svg")}" alt=""><span>Devuelto el ${esc(loan.returnedDate)}</span></div></div>`).join(""):"<p>Aún no hay préstamos anteriores.</p>"}</div></div>
 <aside class="next-return"><h2>Próxima devolución</h2>${nextLoan?`<img class="loan-cover large" src="${esc(nextLoan.cover)}" alt="Portada de ${esc(nextLoan.title)}"><h3>${esc(nextLoan.title)}</h3><i>${esc(nextLoan.author)}</i><strong>${nextLoan.daysRemaining} días restantes</strong><p class="next-return-date"><img src="${asset("icons/calendar/calendar-outline.svg")}" alt=""><span>Devolver antes del<br><b>${esc(nextLoan.date)}</b></span></p>`:"<p>No tienes devoluciones pendientes.</p>"}</aside></div></section></div>`;
}
function profile() {
 const p=state.profile;
 return `<div class="profile-page">${nav("profile")}
 <main class="profile-stage">
  <img class="profile-spread-art" src="${asset("illustrations/bookworm-open-book-original.png")}" alt="" aria-hidden="true">
  <section class="profile-left">
   <img src="${asset("avatars/reader-profile.png")}" alt="Avatar de perfil">
   <h1>${esc(p.name)}</h1><u>@${esc(p.email.split("@")[0])}</u>
   <blockquote>“La mente es el lugar al que siempre puedes recurrir para tener grandes ideas”</blockquote>
  </section>
  <div class="profile-right">
   <div class="profile-title"><h1><img class="profile-heading-icon" src="${navIcon.user}" alt="">Mi perfil</h1><a href="${pageUrls["edit-profile"]}" data-go="edit-profile"><img src="${asset("icons/actions/edit-light.svg")}" alt="">Editar perfil</a></div>
   <section><h2><img class="profile-heading-icon" src="${navIcon.personalInfo}" alt="">Información personal</h2><dl><dt>Nombre:</dt><dd>${esc(p.name)}</dd><dt>Correo electrónico:</dt><dd>${esc(p.email)}</dd><dt>Fecha de registro:</dt><dd>${esc(p.registeredAt ? new Date(p.registeredAt).toLocaleDateString("es-ES") : "—")}</dd></dl></section>
   <section><h2><img class="profile-heading-icon" src="${navIcon.reading}" alt="">Preferencias de lectura</h2><p>Géneros de interés</p><div class="genre-tags">${p.genres.map(g=>`<span>${esc(g)}</span>`).join("")}<a class="genre-add" href="${pageUrls["edit-profile"]}" data-go="edit-profile"><img src="${asset("icons/actions/plus.svg")}" alt="">Añadir</a></div></section>
   <section><h2><img class="profile-heading-icon" src="${navIcon.settings}" alt="">Ajustes de cuenta</h2><button class="settings-row" data-action="logout"><img src="${navIcon.signOut}" alt=""><span>Cerrar sesión</span><span class="settings-arrow" aria-hidden="true">›</span></button></section>
  </div>
 </main></div>`;
}
function editProfile() {
 const p=state.profile;
 return `<div class="profile-page">${nav("profile")}
 <main class="profile-stage profile-edit-stage">
  <img class="profile-spread-art" src="${asset("illustrations/bookworm-open-book-original.png")}" alt="" aria-hidden="true">
  <section class="profile-left">
   <img src="${asset("avatars/reader-profile.png")}" alt="Avatar de perfil">
   <h1>${esc(p.name)}</h1><u>@${esc(p.email.split("@")[0])}</u>
   <blockquote>“La mente es el lugar al que siempre puedes recurrir para tener grandes ideas”</blockquote>
  </section>
  <div class="profile-right edit">
   <div class="profile-title"><h1><img class="profile-heading-icon" src="${navIcon.user}" alt="">Editar perfil</h1></div>
   <section><h2><img class="profile-heading-icon" src="${navIcon.personalInfo}" alt="">Información personal</h2><label class="form-label">Nombre<input class="form-control" id="profile-name" value="${esc(p.name)}" maxlength="100"></label><label class="form-label">Correo electrónico<input class="form-control" id="profile-email" value="${esc(p.email)}" readonly></label><small>Fecha de registro: ${esc(p.registeredAt ? new Date(p.registeredAt).toLocaleDateString("es-ES") : "—")}</small></section>
   <section><h2><img class="profile-heading-icon" src="${navIcon.reading}" alt="">Preferencias de lectura</h2><p>Géneros de interés</p><div class="genre-tags">${p.genres.map((g,i)=>`<span>${esc(g)} <button data-remove-genre="${i}">×</button></span>`).join("")}<button data-action="add-genre">＋ Añadir</button></div></section>
   <div class="edit-actions"><button data-action="save-profile">Guardar cambios</button><a href="${pageUrls.profile}" data-go="profile">Cancelar</a></div>
  </div>
 </main></div>`;
}
function modal() {
 const b=state.selectedBook; if(!b)return "";
 return `<div class="modal-backdrop" data-action="close-modal"><article class="book-modal"><button class="modal-close" data-action="close-modal">×</button><h1>Detalle del libro</h1><div class="modal-book"><img src="${esc(b.cover)}" alt=""><div><h2>${esc(b.title)}</h2><h3>${esc(b.author)}</h3><p>${esc(b.genre)}</p><p>${esc(b.status)}</p></div></div><p class="description">${esc(b.description)}</p><h3>Miembro de Bookworm</h3><p>Préstamo entre miembros · Confirmación del propietario necesaria.</p><div class="modal-actions"><button data-action="request-book">${state.loggedIn?"Solicitar préstamo":"Inicia sesión para solicitarlo"}</button><button data-action="close-modal">Volver al catálogo</button></div></article></div>`;
}
function overlays() {
 return `${state.searchOpen?`<div class="overlay" role="dialog" aria-modal="true" aria-labelledby="search-title"><button class="overlay-backdrop" data-action="close-search" aria-label="Cerrar"></button><div class="search-modal"><button class="close-button" data-action="close-search" aria-label="Cerrar">×</button><h2 id="search-title">Busca tu próxima lectura</h2><input class="form-control" id="global-search" autofocus value="${esc(state.search)}" placeholder="Título o autor…"><div class="search-results">${books.filter(b=>(b.title+" "+b.author+" "+b.genre).toLowerCase().includes(state.search.toLowerCase())).map(b=>`<button data-book="${esc(b.title)}"><img src="${esc(b.cover)}" alt=""><span><strong>${esc(b.title)}</strong><small>${esc(b.author)}</small></span></button>`).join("")}</div></div></div>`:""}
 ${state.pendingReturn?`<div class="return-confirm-backdrop" role="presentation"><section class="return-confirm" role="dialog" aria-modal="true" aria-labelledby="return-confirm-title"><span class="return-confirm-kicker">BOOKWORM · MIS PRÉSTAMOS</span><h2 id="return-confirm-title">Confirmar devolución</h2><p>¿Quieres devolver este libro? Se actualizará tu historial y el ejemplar volverá a estar disponible.</p><div class="return-confirm-book"><span class="return-confirm-mark">✦</span><div><strong>${esc(state.pendingReturn.title)}</strong><small>${esc(state.pendingReturn.author)}</small></div></div><div class="return-confirm-actions"><button type="button" data-action="confirm-return">Sí, devolver libro</button><button type="button" class="secondary" data-action="cancel-return">Cancelar</button></div></section></div>`:""}
 ${state.notice?`<div class="toast" role="status"><span>${esc(state.notice)}</span><button data-action="close-toast">×</button></div>`:""}`;
}
function render() {
 const pages={home,catalog,login,signup,loans,profile,"edit-profile":editProfile};
 app.innerHTML=(pages[state.page]||home)()+siteFooter()+modal()+overlays();
}
function setMenuOpen(open) {
 state.menuOpen=open;
 document.querySelector(".brand-nav")?.setAttribute("data-menu-open",String(open));
 document.getElementById("site-menu")?.classList.toggle("is-open",open);
 const toggle=document.querySelector(".menu-toggle");
 toggle?.setAttribute("aria-expanded",String(open));
 toggle?.setAttribute("aria-label",`${open?"Cerrar":"Abrir"} menú`);
}

function formatDueDate(value) {
  if (!value) return "Sin fecha";
  return new Intl.DateTimeFormat("es-ES",{day:"2-digit",month:"short",year:"numeric"}).format(new Date(`${value}T12:00:00`));
}

function formatTimestamp(value) {
  if (!value) return "—";
  return new Intl.DateTimeFormat("es-ES",{day:"2-digit",month:"short",year:"numeric"}).format(new Date(value));
}

async function loadPageData() {
  try {
    if (["home","catalog"].includes(state.page)) {
      const result = await apiRequest("catalog");
      books = result.items.map((document,index) => {
        const copies = document.ejemplares || [];
        const availableCopy = copies.find(copy => copy.estado === "disponible");
        const copy = availableCopy || copies[0];
        return {
        title:document.title,
        author:document.author,
        genre:document.categorias?.name || "Sin categoría",
        status:availableCopy ? "Disponible" : "No disponible",
        description:document.description || "",
        cover:resolveCoverPath(document.cover_url || asset("books/covers/la-casa-de-los-espiritus.png")),
        spine:asset(bookSpines[index % bookSpines.length]),
        copyId:availableCopy?.id || null
      }; });
      featured = books.slice(0,5);
    }
    if (state.page === "loans") {
      const result = await apiRequest("loans");
      state.loans = result.items.map(loan=>({
        id:String(loan.id),
        title:loan.ejemplares?.documentos?.title || "Documento",
        author:loan.ejemplares?.documentos?.author || "",
        status:loan.status,
        progress:loan.progress ?? 0,
        cover:resolveCoverPath(loan.ejemplares?.documentos?.cover_url || asset("books/covers/la-casa-de-los-espiritus.png")),
        dueAt:loan.due_at,
        date:formatDueDate(loan.due_at),
        returnedDate:formatTimestamp(loan.returned_at),
        daysRemaining:Math.max(0,Math.ceil((new Date(`${loan.due_at}T12:00:00`).getTime()-Date.now())/86400000)),
        crop:"40%"
      }));
    }
    render();
  } catch (error) {
    state.notice = error.message;
    render();
  }
}

async function requestLoan(copyId) {
  try {
    await apiRequest("request-loan",{copyId});
    state.selectedBook = null;
    notify("Préstamo solicitado correctamente.");
  } catch (error) {
    state.selectedBook = null;
    notify(error.message);
  }
}

function returnLoan(loan) {
  if (!loan || loan.status !== "active") return;
  state.pendingReturn = loan;
  render();
  document.querySelector("[data-action=confirm-return]")?.focus();
}

async function confirmReturnLoan() {
  const loan = state.pendingReturn;
  if (!loan) return;
  const button = app.querySelector(`[data-return="${String(loan.id)}"]`);
  if (button?.disabled) return;
  if (button) {
    button.disabled = true;
    button.textContent = "Devolviendo…";
    button.setAttribute("aria-busy", "true");
  }
  state.pendingReturn = null;
  render();
  try {
    const result = await apiRequest("return-loan", {loanId: loan.id});
    if (String(result.loanId) !== String(loan.id)) {
      throw new Error("El servidor no ha confirmado la devolución del préstamo.");
    }
    await loadPageData();
    notify("El préstamo se ha devuelto y el ejemplar vuelve a estar disponible.");
  } catch (error) {
    await loadPageData();
    notify(error.message || "No se ha podido devolver el préstamo. Inténtalo de nuevo.");
  }
}

async function renewLoan(loan) {
  try {
    await apiRequest("renew-loan",{loanId:loan.id});
    await loadPageData();
    notify("El préstamo se ha renovado por 30 días.");
  } catch (error) { notify(error.message); }
}

async function saveProfile() {
  try {
    const result = await apiRequest("update-profile",{name:document.getElementById("profile-name").value});
    state.profile.name = result.user.name;
    go("profile");
  } catch (error) {
    notify(error.message);
  }
}

async function savePreferences(genres) {
  try {
    const result = await apiRequest("update-preferences",{genres});
    state.profile.genres = result.user.genres;
    render();
  } catch (error) {
    notify(error.message);
  }
}

async function logout() {
  try {
    await apiRequest("logout");
    state.loggedIn = false;
    state.profile = {name:"Usuario",email:"",genres:[]};
    state.loginTarget = "home";
    go("login");
  } catch (error) {
    notify(error.message);
  }
}

app.addEventListener("click", e=>{
 if(state.menuOpen && !e.target.closest(".brand-nav"))setMenuOpen(false);
 const goBtn=e.target.closest("[data-go]"); if(goBtn){setMenuOpen(false);e.preventDefault();go(goBtn.dataset.go);return;}
 const bookBtn=e.target.closest("[data-book]"); if(bookBtn){state.selectedBook=books.find(b=>b.title===bookBtn.dataset.book)||null;state.searchOpen=false;render();return;}
 const genre=e.target.closest("[data-genre]"); if(genre){state.catalogGenre=genre.dataset.genre;render();return;}
 const category=e.target.closest("[data-category]"); if(category){state.catalogCategory=category.dataset.category;render();return;}
 const ret=e.target.closest("[data-return]"); if(ret){const loan=state.loans.find(item=>String(item.id)===String(ret.dataset.return));if(loan)void returnLoan(loan);return;}
 const renew=e.target.closest("[data-renew]"); if(renew){const loan=state.loans.find(item=>String(item.id)===renew.dataset.renew);if(loan)void renewLoan(loan);return;}
 const remove=e.target.closest("[data-remove-genre]"); if(remove){const genres=state.profile.genres.filter((_,index)=>index!==Number(remove.dataset.removeGenre));void savePreferences(genres);return;}
 const action=e.target.closest("[data-action]")?.dataset.action;
 if(!action)return;
 if(action!=="toggle-menu" && e.target.closest(".brand-nav"))setMenuOpen(false);
 switch(action){
  case "toggle-menu": setMenuOpen(!state.menuOpen);break;
  case "open-feature-book": {
    const popup=document.getElementById("feature-book-popup");
    popup?.classList.add("is-open");
    popup?.setAttribute("aria-hidden","false");
    document.body.classList.add("book-popup-open");
    popup?.querySelector(".feature-popup-close")?.focus();
    break;
  }
  case "close-feature-book": {
    const popup=document.getElementById("feature-book-popup");
    popup?.classList.remove("is-open");
    popup?.setAttribute("aria-hidden","true");
    document.body.classList.remove("book-popup-open");
    document.querySelector(".library-floating-book")?.focus();
    break;
  }
  case "open-search": state.searchOpen=true;render();setTimeout(()=>document.getElementById("global-search")?.focus(),0);break;
  case "close-search": state.searchOpen=false;render();break;
  case "close-modal": if(e.target.closest(".book-modal")&&!e.target.closest(".modal-close"))break;state.selectedBook=null;render();break;
  case "request-book": if(!state.loggedIn){state.selectedBook=null;go("login");}else if(state.selectedBook?.copyId){void requestLoan(state.selectedBook.copyId);}else{state.selectedBook=null;notify("Este libro no tiene un ejemplar disponible para solicitar.");}break;
  case "confirm-return": void confirmReturnLoan();break;
  case "cancel-return": state.pendingReturn=null;render();break;
  case "close-toast": state.notice="";render();break;
  case "reset-filters": state.catalogGenre="Todos los géneros";state.catalogCategory="Todos";render();break;
  case "clear-genre": state.catalogGenre="Todos los géneros";render();break;
  case "toggle-password": {const input=document.querySelector('[name="password"]');if(input)input.type=input.type==="password"?"text":"password";break;}
  case "logout": void logout();break;
  case "add-genre": {const g=prompt("Añade uno de estos géneros: Ficción, Romance, Clásicos, Fantasía, Misterio o No ficción");if(g?.trim()){void savePreferences([...state.profile.genres,g.trim()]);}break;}
  case "save-profile": void saveProfile();break;
  case "scroll-loans": document.querySelector(".loan-list")?.scrollIntoView({behavior:"smooth"});break;
  case "scroll-history": document.querySelector(".history")?.scrollIntoView({behavior:"smooth"});break;
  case "favorite": go("catalog");break;
  case "notifications": break;
 }
});
app.addEventListener("input",e=>{if(e.target.id==="global-search"){const pos=e.target.selectionStart;state.search=e.target.value;render();const n=document.getElementById("global-search");n?.focus();n?.setSelectionRange(pos,pos);}});
app.addEventListener("submit",async e=>{
 e.preventDefault();
 if(e.target.id==="newsletter-form"){
  const input=e.target.elements.email;
  const feedback=document.getElementById("newsletter-feedback");
  if(!input?.checkValidity()){input?.reportValidity();return;}
  if(feedback)feedback.textContent="¡Gracias! Tu correo es válido. La suscripción se simula en esta versión universitaria.";
  e.target.reset();
  return;
 }
 if(e.target.id==="login-form"){
  const fd=new FormData(e.target),email=String(fd.get("email")||""),password=String(fd.get("password")||"");
  const err=document.getElementById("login-error");
  if(!email||!password){err.textContent="Introduce tu correo electrónico y tu contraseña.";return;}
  try {
    const result = await apiRequest("login",{email,password});
    state.loggedIn = true;
    state.profile = result.user;
    go(state.loginTarget || "home");
  } catch (error) {
    err.textContent=error.message;
  }
  return;
 }
 if(e.target.id==="signup-form"){
  const fd=new FormData(e.target),name=String(fd.get("name")||""),email=String(fd.get("email")||""),pw=String(fd.get("password")||""),confirm=String(fd.get("confirm")||"");
  let msg="";if(!name||!email||!pw||!confirm)msg="Nombre, correo electrónico, contraseña y confirmación son obligatorios.";
  else if(pw.length<8||new TextEncoder().encode(pw).length>72)msg="La contraseña debe tener al menos 8 caracteres y no superar los 72 bytes.";
  else if(pw!==confirm)msg="Las contraseñas no coinciden.";
  else if(!fd.get("accepted"))msg="Acepta la Política de Privacidad y los Términos de Uso.";
  else {
    try {
      const result = await apiRequest("register",{name,email,password:pw});
      state.loggedIn = true;
      state.profile = result.user;
      go(state.loginTarget || "home");
      return;
    } catch (error) {
      msg=error.message;
    }
  }
  document.getElementById("signup-message").textContent=msg;
 }
});
app.addEventListener("keydown",e=>{if(e.key==="Escape"){state.searchOpen=false;state.selectedBook=null;state.pendingReturn=null;document.getElementById("feature-book-popup")?.classList.remove("is-open");document.getElementById("feature-book-popup")?.setAttribute("aria-hidden","true");document.body.classList.remove("book-popup-open");setMenuOpen(false);render();}});
if (app.dataset.serverRendered !== "true") render();
if (["home","catalog","loans"].includes(state.page)) void loadPageData();

window.addEventListener("popstate", () => {
  const path = window.location.pathname.replace(/\/$/, "");
  const rutas = new Map(Object.entries(pageUrls).map(([page,url])=>[new URL(url,window.location.href).pathname,page]));
  state.page = rutas.get(path) || "home";
  state.loginTarget = new URLSearchParams(window.location.search).get("return") || "home";
  void loadPageData();
});
