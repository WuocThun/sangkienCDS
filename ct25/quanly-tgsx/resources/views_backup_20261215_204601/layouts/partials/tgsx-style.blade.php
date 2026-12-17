<style>
        :root {
            --army: #344b35;
            --army-dark: #263b2b;
            --army-light: #edf2eb;
            --gold: #b49a54;
            --text: #263329;
            --muted: #778278;
            --border: #dfe6de;
            --surface: #ffffff;
            --background: #f3f5f1;
            --success: #287447;
            --danger: #b34b42;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
        }

        .page {
            max-width: 1800px;
            margin: 24px auto;
            padding: 0 20px;
        }
/* BỐ CỤC SIDEBAR VÀ NỘI DUNG */
body {
    background: #f3f5f1;
}

.app-layout {
    display: flex;
    min-height: 100vh;
    align-items: stretch;
}

.sidebar {
    width: 255px;
    min-width: 255px;
    min-height: 100vh;
    background: #263b2b;
    color: #fff;
    display: flex;
    flex-direction: column;
    padding: 22px 14px;
}

.sidebar-brand {
    padding: 8px 12px 25px;
    border-bottom: 1px solid rgba(255,255,255,.13);
    margin-bottom: 25px;
}

.sidebar-brand h2 {
    font-size: 18px;
    margin: 0 0 7px;
    color: #fff;
    letter-spacing: .5px;
}

.sidebar-brand p {
    font-size: 11px;
    color: #b9c8b8;
    margin: 0;
}

.menu-title {
    padding: 0 12px;
    margin-bottom: 12px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    color: #aab9a8;
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 7px;
    color: #dce5d9;
    text-decoration: none;
    font-size: 13px;
    transition: .2s;
}

.menu a:hover {
    background: rgba(255,255,255,.09);
    color: #fff;
}

.menu a.active {
    background: #405b42;
    color: #fff;
    border-left: 3px solid #c6ad68;
    font-weight: 600;
}

.menu-icon {
    width: 22px;
    text-align: center;
    font-size: 17px;
}

.menu-text {
    flex: 1;
}

.sidebar-bottom {
    margin-top: auto;
    padding: 16px 12px 5px;
    border-top: 1px solid rgba(255,255,255,.13);
    color: #b9c8b8;
    font-size: 11px;
}

.workspace {
    flex: 1;
    min-width: 0;
}

.page {
    max-width: none;
    margin: 20px;
    padding: 0;
}

@media (max-width: 850px) {
    .sidebar {
        width: 70px;
        min-width: 70px;
        padding: 18px 8px;
    }

    .sidebar-brand h2 {
        font-size: 11px;
        text-align: center;
    }

    .sidebar-brand p,
    .menu-title,
    .menu-text,
    .sidebar-bottom {
        display: none;
    }

    .sidebar-brand {
        padding: 8px 0 20px;
    }

    .menu a {
        justify-content: center;
        padding: 13px 5px;
    }

    .menu-icon {
        font-size: 19px;
    }

    .page {
        margin: 10px;
    }
}


.brand-emblem { display:grid; place-items:center; width:42px; height:42px; border:1px solid var(--gold); border-radius:50%; color:#e5d5a2; margin-bottom:12px; font-weight:700; }
.sidebar { position:sticky; top:0; height:100vh; overflow-y:auto; }
.topbar { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding:14px 20px; background:white; border-bottom:1px solid var(--border); }
.topbar form { display:inline; }
.topbar button { cursor:pointer; color:var(--army-dark); }
</style>
