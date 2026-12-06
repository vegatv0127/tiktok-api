<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TikTok Feed · Powered by vegatv0127/tiktok-api</title>
  <style>
    :root {
      --bg:#07080c; --surface:#11131a; --surface-2:#181b25; --surface-3:#202433;
      --border:rgba(255,255,255,.09); --text:#f5f7fb; --muted:#9aa3b8;
      --cyan:#25f4ee; --rose:#fe2c55; --green:#22c55e;
      --mono:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;
      --sans:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Inter,sans-serif;
    }
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:var(--sans);background:var(--bg);color:var(--text);min-height:100vh}
    button,input,select{font-family:inherit;color:inherit}
    a{color:inherit;text-decoration:none}
    code{font-family:var(--mono)}

    .topbar{position:sticky;top:0;z-index:40;height:64px;padding:0 18px;display:flex;align-items:center;justify-content:space-between;gap:12px;background:rgba(7,8,12,.9);backdrop-filter:blur(14px);border-bottom:1px solid var(--border)}
    .logo{display:flex;align-items:center;gap:9px;font-weight:800;font-size:1.05rem;cursor:pointer;white-space:nowrap}
    .logo-mark{width:28px;height:28px;border-radius:8px;display:grid;place-items:center;background:linear-gradient(135deg,var(--cyan),var(--rose));color:#07080c;font-weight:900}
    .search-bar{flex:1;max-width:480px;display:flex;align-items:center;background:var(--surface-2);border:1px solid var(--border);border-radius:999px;padding:4px 6px 4px 12px;gap:8px}
    .search-bar select{background:var(--surface-3);border:none;border-radius:999px;padding:5px 10px;font-size:.78rem;color:var(--cyan);outline:none;cursor:pointer}
    .search-bar input{flex:1;min-width:70px;background:transparent;border:none;outline:none;font-size:.88rem}
    .search-bar button{background:var(--rose);border:none;border-radius:999px;padding:7px 14px;font-size:.8rem;font-weight:700;cursor:pointer}
    .top-actions{display:flex;align-items:center;gap:8px}
    .chip{background:var(--surface-2);border:1px solid var(--border);border-radius:10px;padding:7px 11px;font-size:.8rem;font-weight:600;cursor:pointer;white-space:nowrap}
    .chip.live{color:var(--green);border-color:rgba(34,197,94,.4);background:rgba(34,197,94,.08)}

    .shell{display:grid;grid-template-columns:244px 1fr;min-height:calc(100vh - 64px)}
    .sidebar{position:sticky;top:64px;height:calc(100vh - 64px);overflow-y:auto;padding:16px 12px 90px;border-right:1px solid var(--border);background:rgba(17,19,26,.45)}
    .nav-item{width:100%;display:flex;align-items:center;gap:12px;padding:11px 12px;border-radius:12px;border:none;background:transparent;font-size:.94rem;font-weight:600;color:var(--muted);cursor:pointer;text-align:left}
    .nav-item:hover{background:var(--surface-2);color:var(--text)}
    .nav-item.active{background:linear-gradient(90deg,rgba(254,44,85,.16),transparent);color:var(--rose)}
    .side-div{height:1px;background:var(--border);margin:14px 8px}
    .side-head{font-size:.74rem;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);padding:0 10px 8px;font-weight:700}
    .mini-user{display:flex;align-items:center;gap:10px;width:100%;padding:8px 10px;border-radius:10px;border:none;background:transparent;cursor:pointer;text-align:left}
    .mini-user:hover{background:var(--surface-2)}
    .avatar{width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;background:linear-gradient(135deg,var(--cyan),var(--rose));display:grid;place-items:center;font-weight:800;font-size:.85rem;color:#07080c}
    .avatar.lg{width:72px;height:72px;font-size:1.45rem}
    .verified{display:inline-grid;place-items:center;width:14px;height:14px;border-radius:50%;background:var(--cyan);color:#07080c;font-size:.62rem;font-weight:900;margin-left:4px}

    .stage{padding:24px 24px 110px;max-width:1120px;width:100%;margin:0 auto}
    .view-head{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px}
    .view-title{font-size:1.4rem;font-weight:800}
    .view-sub{font-size:.86rem;color:var(--muted)}

    .feed-stack{display:flex;flex-direction:column;align-items:center;gap:28px}
    .feed-item{display:grid;grid-template-columns:minmax(280px,370px) 62px;gap:14px;align-items:end;width:100%;max-width:446px}
    .phone-card{position:relative;aspect-ratio:9/16;border-radius:20px;overflow:hidden;background:#0c0e14;border:1px solid rgba(255,255,255,.12);box-shadow:0 22px 60px rgba(0,0,0,.55)}
    .phone-card video{width:100%;height:100%;object-fit:cover;display:block;cursor:pointer;background:#0a0c12}
    .video-grad{position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.28) 0%,transparent 25%,transparent 55%,rgba(0,0,0,.9) 100%);pointer-events:none}
    .video-top{position:absolute;top:12px;left:12px;right:12px;display:flex;justify-content:space-between;align-items:center;z-index:2}
    .pill-badge{padding:4px 10px;border-radius:999px;font-size:.72rem;font-weight:700;background:rgba(0,0,0,.58);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.15);cursor:pointer}
    .play-ind{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:56px;height:56px;border-radius:50%;background:rgba(0,0,0,.55);display:grid;place-items:center;font-size:1.3rem;pointer-events:none;opacity:0;transition:.16s}
    .phone-card.paused .play-ind{opacity:1}
    .video-overlay{position:absolute;left:14px;right:14px;bottom:14px;z-index:2}
    .creator-link{display:inline-flex;align-items:center;gap:8px;font-weight:800;font-size:.95rem;margin-bottom:6px;cursor:pointer}
    .creator-link:hover{color:var(--cyan)}
    .caption{font-size:.85rem;line-height:1.45;margin-bottom:10px}
    .hashtag-btn{color:var(--cyan);font-weight:700;background:none;border:none;cursor:pointer;font-size:inherit}
    .sound-bar{display:inline-flex;align-items:center;gap:7px;padding:5px 10px;border-radius:999px;background:rgba(255,255,255,.12);backdrop-filter:blur(8px);font-size:.76rem;cursor:pointer;max-width:100%}
    .sound-bar span{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

    .rail{display:flex;flex-direction:column;align-items:center;gap:14px}
    .rail-btn{display:flex;flex-direction:column;align-items:center;gap:4px;border:none;background:transparent;cursor:pointer;font-size:.74rem;font-weight:700;color:var(--muted)}
    .rail-circle{width:46px;height:46px;border-radius:50%;display:grid;place-items:center;background:var(--surface-2);border:1px solid var(--border);font-size:1.15rem;color:var(--text)}
    .rail-btn:hover .rail-circle{border-color:var(--cyan)}
    .rail-btn.liked .rail-circle{color:var(--rose);border-color:rgba(254,44,85,.5)}
    .disc{width:44px;height:44px;border-radius:50%;background:radial-gradient(circle at center,#fff 0 4px,#1b1e28 5px 13px,#353b4e 14px 100%);border:2px solid rgba(37,244,238,.45);animation:spin 5s linear infinite;cursor:pointer}
    @keyframes spin{to{transform:rotate(360deg)}}

    .video-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px}
    .grid-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;overflow:hidden;cursor:pointer;transition:.16s}
    .grid-card:hover{border-color:var(--cyan);transform:translateY(-2px)}
    .grid-thumb{position:relative;aspect-ratio:9/13;background:#10131d;overflow:hidden}
    .grid-thumb img{width:100%;height:100%;object-fit:cover;display:block}
    .grid-stat{position:absolute;left:10px;bottom:10px;padding:3px 8px;border-radius:999px;background:rgba(0,0,0,.65);font-size:.72rem;font-weight:700}
    .grid-body{padding:10px 12px}
    .grid-title{font-size:.82rem;font-weight:600;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:6px}
    .grid-meta{display:flex;justify-content:space-between;font-size:.74rem;color:var(--muted)}

    .hero-panel{background:linear-gradient(135deg,rgba(37,244,238,.08),rgba(254,44,85,.08)),var(--surface);border:1px solid var(--border);border-radius:18px;padding:20px;margin-bottom:18px}
    .stat-row{display:flex;flex-wrap:wrap;gap:18px;margin-top:10px}
    .stat-pill{background:transparent;border:none;cursor:pointer;font-size:.88rem}
    .stat-pill strong{font-size:1rem;margin-right:4px}
    .stat-pill span{color:var(--muted)}
    .tabs-bar{display:flex;gap:8px;border-bottom:1px solid var(--border);margin-bottom:18px;padding-bottom:10px;flex-wrap:wrap}
    .tab-btn{padding:7px 14px;border-radius:999px;border:1px solid var(--border);background:var(--surface);color:var(--muted);font-size:.84rem;font-weight:700;cursor:pointer}
    .tab-btn.active{background:var(--text);color:var(--bg);border-color:var(--text)}
    .dl-form{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
    .dl-form input{flex:1;min-width:220px;padding:11px 14px;border-radius:12px;border:1px solid var(--border);background:var(--bg);outline:none}
    .primary-btn{padding:11px 18px;border-radius:12px;border:none;font-weight:700;cursor:pointer;background:linear-gradient(135deg,var(--cyan),#13b8b3);color:#061013}
    .load-more-wrap{display:flex;justify-content:center;margin-top:20px}

    .drawer-bg,.modal-bg{position:fixed;inset:0;z-index:60;background:rgba(0,0,0,.7);display:none}
    .drawer-bg.open{display:flex;justify-content:flex-end}
    .modal-bg.open{display:grid;place-items:center;padding:16px}
    .drawer{width:min(440px,100%);height:100%;background:var(--surface);border-left:1px solid var(--border);display:flex;flex-direction:column}
    .drawer-head{padding:16px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}
    .drawer-body{flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:10px}
    .comment-card{padding:12px;border-radius:12px;background:var(--surface-2);border:1px solid var(--border)}
    .modal{width:min(420px,100%);background:var(--surface);border:1px solid var(--border);border-radius:18px;overflow:hidden}

    .php-bar{position:fixed;left:260px;right:16px;bottom:14px;z-index:35;background:rgba(17,19,26,.94);backdrop-filter:blur(12px);border:1px solid rgba(37,244,238,.3);border-radius:14px;padding:9px 14px;display:flex;align-items:center;justify-content:space-between;gap:10px}
    .php-bar.hidden{display:none}
    .php-bar code{font-size:.76rem;color:var(--cyan);overflow-x:auto;white-space:nowrap}
    .toast{position:fixed;top:76px;right:18px;z-index:90;background:var(--surface-3);border:1px solid var(--cyan);padding:10px 14px;border-radius:10px;font-size:.84rem;display:none}
    .toast.show{display:block}

    @media (max-width:860px){
      .shell{grid-template-columns:1fr}
      .sidebar{position:fixed;top:auto;bottom:0;left:0;right:0;height:60px;z-index:45;display:flex;justify-content:space-around;align-items:center;padding:4px 8px;border-right:none;border-top:1px solid var(--border);background:rgba(11,13,18,.96)}
      .side-div,.side-head,.mini-user{display:none}
      .nav-item{flex-direction:column;gap:2px;font-size:.7rem;padding:6px 8px;justify-content:center}
      .php-bar{left:12px;right:12px;bottom:68px}
      .stage{padding:16px 14px 140px}
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="logo" onclick="navigate('feed')">
      <span class="logo-mark">♪</span><span>tiktok-api</span>
    </div>
    <form class="search-bar" onsubmit="handleSearch(event)">
      <select id="searchType">
        <option value="videos">Videos</option>
        <option value="hashtags">Hashtags</option>
      </select>
      <input id="searchInput" type="text" placeholder="Search videos or #hashtags..." />
      <button type="submit">Search</button>
    </form>
    <div class="top-actions">
      <select id="regionSelect" class="chip" onchange="changeRegion(this.value)"></select>
      <span class="chip live">● Live TikWM</span>
      <button class="chip" onclick="document.getElementById('phpBar').classList.toggle('hidden')">PHP</button>
    </div>
  </header>

  <div class="shell">
    <aside class="sidebar">
      <button class="nav-item active" data-view="feed" onclick="navigate('feed')"><span>🔥</span><span>For You</span></button>
      <button class="nav-item" data-view="downloader" onclick="navigate('downloader')"><span>⬇️</span><span>Downloader</span></button>
      <button class="nav-item" data-view="hashtag" onclick="navigate('hashtag')"><span>#️⃣</span><span>Hashtags</span></button>
      <button class="nav-item" data-view="music" onclick="navigate('music')"><span>🎵</span><span>Sounds</span></button>
      <button class="nav-item" data-view="profile" onclick="navigate('profile')"><span>👤</span><span>Creators</span></button>
      <div class="side-div"></div>
      <div class="side-head">Similar Accounts</div>
      <div id="sidebarUsers"></div>
    </aside>

    <main class="stage" id="stage"></main>
  </div>

  <div class="php-bar" id="phpBar">
    <code id="phpCall">TiktokApiFacade::getTrendingVideo('GET', 'VN', 10);</code>
    <button class="chip" onclick="copyText(document.getElementById('phpCall').textContent)">Copy PHP</button>
  </div>

  <div class="drawer-bg" id="drawerBg" onclick="if(event.target===this) closeDrawer()">
    <div class="drawer">
      <div class="drawer-head">
        <strong id="drawerTitle">Details</strong>
        <button class="chip" onclick="closeDrawer()">Close</button>
      </div>
      <div class="drawer-body" id="drawerBody"></div>
    </div>
  </div>

  <div class="modal-bg" id="playerModal" onclick="if(event.target===this) closePlayerModal()">
    <div class="modal" id="playerModalBody"></div>
  </div>

  <div class="toast" id="toast"></div>

  <script>
    const API_BASE = "/api/tiktok";
    const state = {
      view: "feed",
      region: "VN",
      muted: true,
      likedIds: new Set(),
      activeUser: "tiktok",
      profileTab: "posts",
      activeHashtag: "fyp",
      activeMusicId: "",
      activeMusicUrl: "",
      dlUrl: "",
      searchQuery: "",
      searchMode: "videos",
      cursor: 0,
      commentUrl: "",
      commentCursor: 0
    };

    const esc = (s) => String(s ?? "").replace(/[&<>"']/g, m => ({ "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;" }[m]));
    const fmt = (n) => { n = Number(n || 0); return n >= 1e9 ? (n/1e9).toFixed(1)+"B" : n >= 1e6 ? (n/1e6).toFixed(1)+"M" : n >= 1e3 ? (n/1e3).toFixed(1)+"K" : String(n); };
    const setPhp = (s) => document.getElementById("phpCall").textContent = s;

    function showToast(msg) {
      const t = document.getElementById("toast");
      t.textContent = msg;
      t.classList.add("show");
      clearTimeout(showToast._t);
      showToast._t = setTimeout(() => t.classList.remove("show"), 2400);
    }

    function copyText(txt) {
      navigator.clipboard.writeText(txt).then(() => showToast("Copied!"));
    }

    async function apiGet(path, params = {}) {
      const qs = new URLSearchParams(params).toString();
      const res = await fetch(`${API_BASE}/${path}${qs ? "?" + qs : ""}`);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      return await res.json();
    }

    function avatarHtml(url, name, lg = false) {
      const c = lg ? "avatar lg" : "avatar";
      if (url) return `<img class="${c}" src="${esc(url)}" referrerpolicy="no-referrer" alt="${esc(name)}" />`;
      return `<div class="${c}">${esc((name || "T").charAt(0).toUpperCase())}</div>`;
    }

    function linkifyTags(text) {
      return esc(text).replace(/#([A-Za-z0-9_]+)/g, (_, tag) =>
        `<button class="hashtag-btn" onclick="openHashtag('${tag}')">#${tag}</button>`
      );
    }

    function navigate(view) {
      state.view = view;
      state.cursor = 0;
      document.querySelectorAll(".nav-item").forEach(b => b.classList.toggle("active", b.dataset.view === view));
      renderView();
    }

    async function initRegions() {
      try {
        setPhp("TiktokApiFacade::getRegions('GET');");
        const regions = await apiGet("regions");
        const list = Array.isArray(regions) && regions.length ? regions : [
          { code: "VN", name: "Vietnam" },
          { code: "PH", name: "Philippines" },
          { code: "US", name: "United States" }
        ];
        document.getElementById("regionSelect").innerHTML = list.map(r => {
          const code = r.code || r.region || r;
          return `<option value="${esc(code)}" ${code === state.region ? "selected" : ""}>🌍 ${esc(code)}</option>`;
        }).join("");
      } catch {
        document.getElementById("regionSelect").innerHTML = `<option value="VN">🌍 VN</option><option value="PH">🌍 PH</option><option value="US">🌍 US</option>`;
      }
    }

    async function loadSidebarSimilar() {
      try {
        const users = await apiGet("user/similar", { unique_id: state.activeUser, count: 6 });
        document.getElementById("sidebarUsers").innerHTML = (users || []).map(u => {
          const handle = u.uniqueId || u.unique_id || "user";
          return `
            <button class="mini-user" onclick="openProfile('${esc(handle)}')">
              ${avatarHtml(u.avatar, handle)}
              <div style="overflow:hidden;">
                <div style="font-size:.84rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                  ${esc(u.nickname || handle)}${u.verified ? '<span class="verified">✓</span>' : ''}
                </div>
                <div style="font-size:.74rem;color:var(--muted);">@${esc(handle)}</div>
              </div>
            </button>`;
        }).join("");
      } catch {}
    }

    function changeRegion(reg) { state.region = reg; navigate("feed"); }

    function handleSearch(e) {
      e.preventDefault();
      const q = document.getElementById("searchInput").value.trim().replace(/^#/, "");
      if (!q) return;
      state.searchQuery = q;
      state.searchMode = document.getElementById("searchType").value;
      navigate("search");
    }

    async function renderView() {
      const stage = document.getElementById("stage");
      stage.innerHTML = `<div class="hero-panel">Loading live TikWM data...</div>`;
      try {
        if (state.view === "feed") await renderFeed(stage);
        else if (state.view === "downloader") renderDownloader(stage);
        else if (state.view === "hashtag") await renderHashtag(stage, state.activeHashtag);
        else if (state.view === "music") await renderMusic(stage, state.activeMusicId);
        else if (state.view === "profile") await renderProfile(stage, state.activeUser);
        else if (state.view === "search") await renderSearch(stage);
      } catch (err) {
        stage.innerHTML = `<div class="hero-panel">Failed to load: ${esc(err.message)}. <button class="chip" onclick="renderView()">Retry</button></div>`;
      }
    }

    async function renderFeed(stage) {
      setPhp(`TiktokApiFacade::getTrendingVideo('GET', '${state.region}', 10);`);
      const videos = await apiGet("trending", { region: state.region, count: 10 });
      if (!Array.isArray(videos) || !videos.length) {
        stage.innerHTML = `<div class="hero-panel">No videos returned (TikWM rate-limit is 1 req / 10 sec). <button class="chip" onclick="renderView()">Retry</button></div>`;
        return;
      }

      stage.innerHTML = `
        <div class="view-head">
          <div><div class="view-title">For You · ${esc(state.region)}</div><div class="view-sub">Auto-plays video in viewport</div></div>
          <button class="chip" onclick="toggleMuteAll()">${state.muted ? "🔇 Unmute" : "🔊 Mute"}</button>
        </div>
        <div class="feed-stack">${videos.map((v, i) => feedCardHtml(v, i)).join("")}</div>
      `;
      observeFeedVideos();
    }

    function feedCardHtml(v, i) {
      const handle = v.author?.unique_id || "creator";
      const url = `https://www.tiktok.com/@${handle}/video/${v.video_id}`;
      const src = v.hdplay || v.play || v.wmplay || "";
      const liked = state.likedIds.has(v.video_id);
      return `
        <article class="feed-item">
          <div class="phone-card" id="card-${i}" onclick="toggleVideo(${i})">
            <video id="vid-${i}" src="${esc(src)}" poster="${esc(v.cover || "")}" referrerpolicy="no-referrer" loop playsinline ${state.muted ? "muted" : ""}></video>
            <div class="video-grad"></div>
            <div class="video-top" onclick="event.stopPropagation()">
              <span class="pill-badge">🌍 ${esc(v.region || state.region)} · ${v.duration || 0}s</span>
              <button class="pill-badge" onclick="toggleMuteAll()">${state.muted ? "🔇" : "🔊"}</button>
            </div>
            <div class="play-ind">▶</div>
            <div class="video-overlay" onclick="event.stopPropagation()">
              <div class="creator-link" onclick="openProfile('${esc(handle)}')">
                ${avatarHtml(v.author?.avatar, handle)}<span>@${esc(handle)}</span>
              </div>
              <div class="caption">${linkifyTags(v.title || "")}</div>
              <div class="sound-bar" onclick="openMusic('${esc(v.music_info?.id || "")}')">
                <span>🎵</span><span>${esc(v.music_info?.title || "Original Sound")}</span>
              </div>
            </div>
          </div>
          <div class="rail">
            <button class="rail-btn ${liked ? "liked" : ""}" onclick="toggleLike('${esc(v.video_id)}', this)">
              <span class="rail-circle">♥</span><span>${fmt((v.digg_count || 0) + (liked ? 1 : 0))}</span>
            </button>
            <button class="rail-btn" onclick="openComments('${esc(url)}')">
              <span class="rail-circle">💬</span><span>${fmt(v.comment_count)}</span>
            </button>
            <button class="rail-btn" onclick="copyText('${esc(url)}')">
              <span class="rail-circle">↗</span><span>${fmt(v.share_count)}</span>
            </button>
            <button class="rail-btn" onclick="prefillDownloader('${esc(url)}')">
              <span class="rail-circle">⬇</span><span>${fmt(v.download_count)}</span>
            </button>
            <div class="disc" onclick="openMusic('${esc(v.music_info?.id || "")}')"></div>
          </div>
        </article>`;
    }

    function observeFeedVideos() {
      const obs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          const vid = entry.target;
          const card = vid.closest(".phone-card");
          if (entry.isIntersecting) {
            vid.play().then(() => card?.classList.remove("paused")).catch(() => card?.classList.add("paused"));
          } else {
            vid.pause();
            card?.classList.add("paused");
          }
        });
      }, { threshold: 0.65 });
      document.querySelectorAll(".phone-card video").forEach(v => obs.observe(v));
    }

    function toggleVideo(i) {
      const v = document.getElementById(`vid-${i}`);
      const c = document.getElementById(`card-${i}`);
      if (!v) return;
      if (v.paused) { v.play(); c.classList.remove("paused"); }
      else { v.pause(); c.classList.add("paused"); }
    }

    function toggleMuteAll() {
      state.muted = !state.muted;
      document.querySelectorAll("video").forEach(v => v.muted = state.muted);
      document.querySelectorAll(".video-top button.pill-badge").forEach(b => b.textContent = state.muted ? "🔇" : "🔊");
    }

    function toggleLike(id, btn) {
      if (state.likedIds.has(id)) state.likedIds.delete(id); else state.likedIds.add(id);
      btn.classList.toggle("liked");
    }

    function prefillDownloader(url) { state.dlUrl = url; navigate("downloader"); runDownloader(); }

    function renderDownloader(stage) {
      stage.innerHTML = `
        <div class="hero-panel">
          <div class="view-title">No-Watermark Video Downloader</div>
          <div class="view-sub"><code>TiktokApiFacade::getVideoNoWaterMark()</code></div>
          <form class="dl-form" onsubmit="event.preventDefault();runDownloader();">
            <input id="dlUrl" type="text" value="${esc(state.dlUrl)}" placeholder="Paste TikTok video URL..." />
            <select id="dlHd" class="chip"><option value="1">HD (1)</option><option value="0">SD (0)</option></select>
            <button class="primary-btn" type="submit">Fetch Video</button>
          </form>
        </div>
        <div id="dlOut"></div>`;
    }

    async function runDownloader() {
      const url = document.getElementById("dlUrl").value.trim();
      const hd = document.getElementById("dlHd").value;
      if (!url) return;
      setPhp(`TiktokApiFacade::getVideoNoWaterMark('GET', '${url}', ${hd});`);
      const d = await apiGet("download", { url, hd });
      const src = d.hdplay || d.play || d.wmplay || "";
      document.getElementById("dlOut").innerHTML = src ? `
        <div class="hero-panel" style="display:grid;grid-template-columns:minmax(200px,240px) 1fr;gap:18px;align-items:center;">
          <video src="${esc(src)}" poster="${esc(d.cover || "")}" referrerpolicy="no-referrer" controls playsinline style="width:100%;border-radius:14px;aspect-ratio:9/16;object-fit:cover;"></video>
          <div>
            <h3 style="margin-bottom:8px;">${esc(d.title || "Resolved Video")}</h3>
            <p class="view-sub" style="margin-bottom:14px;">@${esc(d.author?.unique_id || "creator")} · ▶ ${fmt(d.play_count)}</p>
            <a class="primary-btn" href="${esc(src)}" target="_blank" rel="noreferrer">Open / Download MP4</a>
          </div>
        </div>` : `<div class="hero-panel">Could not resolve video URL.</div>`;
    }

    async function openComments(url, append = false) {
      if (!append) { state.commentUrl = url; state.commentCursor = 0; }
      else { state.commentCursor += 15; }
      setPhp(`TiktokApiFacade::getCommentsVideo('GET', '${state.commentUrl}', 15, ${state.commentCursor});`);
      document.getElementById("drawerTitle").textContent = "Comments";
      document.getElementById("drawerBg").classList.add("open");
      const body = document.getElementById("drawerBody");
      if (!append) body.innerHTML = `<div class="view-sub">Loading comments...</div>`;
      const comments = await apiGet("comments", { url: state.commentUrl, count: 15, cursor: state.commentCursor });
      const html = (comments || []).map(c => `
        <div class="comment-card">
          <div style="display:flex;justify-content:space-between;font-size:.8rem;margin-bottom:4px;">
            <strong>@${esc(c.user?.unique_id || "user")}</strong>
            <span style="color:var(--muted)">♥ ${fmt(c.digg_count || 0)}</span>
          </div>
          <div style="font-size:.86rem;">${esc(c.text || "")}</div>
        </div>`).join("");
      const oldMore = document.getElementById("moreCommentsBtn");
      if (oldMore) oldMore.remove();
      if (!append) body.innerHTML = html || `<div class="view-sub">No comments found.</div>`;
      else body.insertAdjacentHTML("beforeend", html);
      if (comments && comments.length >= 15) {
        body.insertAdjacentHTML("beforeend", `<button id="moreCommentsBtn" class="chip" onclick="openComments(state.commentUrl, true)">Load More Comments</button>`);
      }
    }

    function closeDrawer() { document.getElementById("drawerBg").classList.remove("open"); }

    function openHashtag(tag) { state.activeHashtag = tag; navigate("hashtag"); }

    async function renderHashtag(stage, tag, append = false) {
      setPhp(`TiktokApiFacade::getHashTagDetail('GET', '${tag}');`);
      const detail = await apiGet("hashtag/info", { challenge_name: tag });
      const videos = detail?.id ? await apiGet("hashtag/posts", { challenge_id: detail.id, count: 12, cursor: state.cursor }) : [];
      if (!append) {
        stage.innerHTML = `
          <div class="hero-panel">
            <h2>#${esc(detail.cha_name || tag)}</h2>
            <div class="stat-row">
              <div class="stat-pill"><strong>${fmt(detail.user_count)}</strong><span>creators</span></div>
              <div class="stat-pill"><strong>${fmt(detail.view_count)}</strong><span>views</span></div>
            </div>
          </div>
          <div class="video-grid" id="tagGrid">${gridHtml(videos)}</div>
          <div class="load-more-wrap"><button class="chip" onclick="state.cursor+=12;renderHashtag(document.getElementById('stage'),'${esc(tag)}',true)">Load More</button></div>`;
      } else {
        document.getElementById("tagGrid").insertAdjacentHTML("beforeend", gridHtml(videos, true));
      }
    }

    function openMusic(id) { state.activeMusicId = id; navigate("music"); }

    async function renderMusic(stage, id, append = false) {
      const musicUrl = state.activeMusicUrl || (id ? `https://www.tiktok.com/music/sound-${id}` : "");
      const detail = musicUrl ? await apiGet("music/info", { url: musicUrl }) : {};
      const mid = detail.id || id;
      setPhp(`TiktokApiFacade::getVideosByMusicId('GET', ${mid || 0}, 12, ${state.cursor});`);
      const videos = mid ? await apiGet("music/posts", { music_id: mid, count: 12, cursor: state.cursor }) : [];
      if (!append) {
        stage.innerHTML = `
          <div class="hero-panel">
            <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap;justify-content:space-between;">
              <div><h2>🎵 ${esc(detail.title || "Sound Explorer")}</h2><div class="view-sub">Music ID: ${esc(mid || "enter URL")}</div></div>
              <form class="dl-form" style="margin:0;" onsubmit="event.preventDefault();state.activeMusicUrl=document.getElementById('mUrl').value;state.cursor=0;renderView();">
                <input id="mUrl" type="text" placeholder="Paste TikTok music URL..." />
                <button class="primary-btn" type="submit">Load</button>
              </form>
            </div>
          </div>
          <div class="video-grid" id="musicGrid">${gridHtml(videos)}</div>
          ${mid ? `<div class="load-more-wrap"><button class="chip" onclick="state.cursor+=12;renderMusic(document.getElementById('stage'),'${esc(mid)}',true)">Load More</button></div>` : ""}`;
      } else {
        document.getElementById("musicGrid").insertAdjacentHTML("beforeend", gridHtml(videos, true));
      }
    }

    function openProfile(handle) { state.activeUser = handle.replace(/^@/, ""); state.profileTab = "posts"; navigate("profile"); }

    async function renderProfile(stage, handle, append = false) {
      const endpoint = state.profileTab === "liked" ? "user/liked" : "user/posts";
      setPhp(`TiktokApiFacade::${state.profileTab === "liked" ? "getUserLiked" : "getVideosByUser"}('GET', '${handle}', 12, ${state.cursor});`);
      const [similar, videos] = await Promise.all([
        append ? Promise.resolve([]) : apiGet("user/similar", { unique_id: handle, count: 5 }),
        apiGet(endpoint, { unique_id: handle, count: 12, cursor: state.cursor })
      ]);
      if (!append) {
        const user = (similar || []).find(u => (u.uniqueId || u.unique_id) === handle) || videos?.[0]?.author || { uniqueId: handle, nickname: handle };
        const uid = user.id || 0;
        stage.innerHTML = `
          <div class="hero-panel">
            <div style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;">
              ${avatarHtml(user.avatar, handle, true)}
              <div>
                <h2>${esc(user.nickname || handle)}${user.verified ? '<span class="verified">✓</span>' : ''}</h2>
                <div class="view-sub">@${esc(handle)} · ID ${esc(uid)}</div>
                <div class="stat-row">
                  ${uid ? `<button class="stat-pill" onclick="openFollow('following',${uid})"><strong>${fmt(user.followingCount || 0)}</strong><span>Following</span></button>
                           <button class="stat-pill" onclick="openFollow('followers',${uid})"><strong>${fmt(user.followerCount || 0)}</strong><span>Followers</span></button>` : ""}
                </div>
              </div>
            </div>
          </div>
          <div class="tabs-bar">
            <button class="tab-btn ${state.profileTab==="posts"?"active":""}" onclick="state.profileTab='posts';state.cursor=0;renderView()">Videos</button>
            <button class="tab-btn ${state.profileTab==="liked"?"active":""}" onclick="state.profileTab='liked';state.cursor=0;renderView()">Liked</button>
          </div>
          <div class="video-grid" id="profileGrid">${gridHtml(videos)}</div>
          <div class="load-more-wrap"><button class="chip" onclick="state.cursor+=12;renderProfile(document.getElementById('stage'),'${esc(handle)}',true)">Load More</button></div>`;
      } else {
        document.getElementById("profileGrid").insertAdjacentHTML("beforeend", gridHtml(videos, true));
      }
    }

    async function openFollow(type, userId) {
      setPhp(`TiktokApiFacade::${type === "followers" ? "getUserFollowers" : "getUserFollowing"}('GET', ${userId}, 50, 0, 0);`);
      document.getElementById("drawerTitle").textContent = type.toUpperCase();
      document.getElementById("drawerBg").classList.add("open");
      const users = await apiGet(`user/${type}`, { user_id: userId, count: 50, time: 0, cursor: 0 });
      document.getElementById("drawerBody").innerHTML = (users || []).map(u => {
        const h = u.unique_id || u.uniqueId || "user";
        return `<div class="comment-card" style="cursor:pointer;" onclick="closeDrawer();openProfile('${esc(h)}')"><strong>@${esc(h)}</strong> · ${esc(u.nickname || "")}</div>`;
      }).join("") || `<div class="view-sub">Empty list.</div>`;
    }

    async function renderSearch(stage, append = false) {
      const q = state.searchQuery;
      if (state.searchMode === "hashtags") {
        setPhp(`TiktokApiFacade::getHashTagBYKeyword('GET', '${q}', 12, ${state.cursor});`);
        const tags = await apiGet("search/hashtags", { keyword: q, count: 12, cursor: state.cursor });
        stage.innerHTML = `<div class="view-head"><div class="view-title">#${esc(q)}</div></div><div class="video-grid">${(tags || []).map(h => `
          <div class="grid-card" onclick="openHashtag('${esc(h.cha_name)}')">
            <div class="grid-body"><div style="font-weight:800;color:var(--cyan);">#${esc(h.cha_name)}</div><div class="grid-meta"><span>${fmt(h.user_count)} users</span><span>${fmt(h.view_count)} views</span></div></div>
          </div>`).join("") || `<div class="hero-panel">No hashtags found.</div>`}</div>`;
        return;
      }
      setPhp(`TiktokApiFacade::getVideoByKeyword('GET', '${q}', 12, ${state.cursor});`);
      const videos = await apiGet("search/videos", { keyword: q, count: 12, cursor: state.cursor });
      if (!append) {
        stage.innerHTML = `
          <div class="view-head"><div class="view-title">Results for "${esc(q)}"</div></div>
          <div class="video-grid" id="searchGrid">${gridHtml(videos)}</div>
          <div class="load-more-wrap"><button class="chip" onclick="state.cursor+=12;renderSearch(document.getElementById('stage'),true)">Load More</button></div>`;
      } else {
        document.getElementById("searchGrid").insertAdjacentHTML("beforeend", gridHtml(videos, true));
      }
    }

    function gridHtml(videos, appendMode = false) {
      if (!Array.isArray(videos) || !videos.length) return appendMode ? "" : `<div class="hero-panel">No videos found.</div>`;
      return videos.map(v => {
        const encoded = encodeURIComponent(JSON.stringify(v));
        return `
          <div class="grid-card" onclick="openPlayerModal('${encoded}')">
            <div class="grid-thumb">
              ${v.cover ? `<img src="${esc(v.cover)}" referrerpolicy="no-referrer" alt="" />` : ""}
              <span class="grid-stat">▶ ${fmt(v.play_count)}</span>
            </div>
            <div class="grid-body">
              <div class="grid-title">${esc(v.title || "TikTok Video")}</div>
              <div class="grid-meta"><span>@${esc(v.author?.unique_id || "creator")}</span><span>♥ ${fmt(v.digg_count)}</span></div>
            </div>
          </div>`;
      }).join("");
    }

    function openPlayerModal(encoded) {
      const v = JSON.parse(decodeURIComponent(encoded));
      const src = v.hdplay || v.play || v.wmplay || "";
      const handle = v.author?.unique_id || "creator";
      const url = `https://www.tiktok.com/@${handle}/video/${v.video_id}`;
      document.getElementById("playerModalBody").innerHTML = `
        <video src="${esc(src)}" poster="${esc(v.cover || "")}" referrerpolicy="no-referrer" controls autoplay playsinline style="width:100%;aspect-ratio:9/16;object-fit:cover;background:#000;"></video>
        <div style="padding:14px;">
          <div style="font-weight:700;margin-bottom:6px;cursor:pointer;color:var(--cyan);" onclick="closePlayerModal();openProfile('${esc(handle)}')">@${esc(handle)}</div>
          <div style="font-size:.86rem;margin-bottom:12px;">${esc(v.title || "")}</div>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button class="chip" onclick="closePlayerModal();openComments('${esc(url)}')">💬 Comments</button>
            <button class="chip" onclick="closePlayerModal();prefillDownloader('${esc(url)}')">⬇ Download</button>
            <button class="chip" onclick="closePlayerModal()">Close</button>
          </div>
        </div>`;
      document.getElementById("playerModal").classList.add("open");
    }

    function closePlayerModal() {
      document.getElementById("playerModalBody").innerHTML = "";
      document.getElementById("playerModal").classList.remove("open");
    }

    initRegions();
    loadSidebarSimilar();
    renderView();
  </script>
</body>
</html>
