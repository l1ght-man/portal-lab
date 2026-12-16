<?php
require_once __DIR__ . '/config.php';

function page_head($title) {
    $u = current_user();
    $cur = basename($_SERVER['SCRIPT_NAME']);
    $pill = IS_DEMO
        ? '<span class="pill warn">demo</span>'
        : '<span class="pill off">challenge</span>';

    $link = function ($href, $label, $file) use ($cur) {
        $a = ($cur === $file) ? ' aria-current="page"' : '';
        return '<li><a href="' . $href . '"' . $a . '>' . $label . '</a></li>';
    };

    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . h($title) . ' · ' . BRAND . '</title>';

    if (IS_DEMO) {
        // DEMO: old-school DVWA-style frame (red accent, grey left menu, white
        // content box). Inline-only, no shared skin with the student lab.
        echo '<style>'
           . 'body{font:13px/1.55 Arial,Helvetica,sans-serif;margin:0;background:#e7e7e7;color:#1a1a1a}'
           . '#wrap{max-width:980px;margin:16px auto;background:#fff;border:1px solid #c7c7c7}'
           . '#hd{background:#f3f3f3;border-bottom:3px solid #c00;padding:13px 18px}'
           . '#hd .logo{color:#c00;font-size:25px;font-weight:bold;letter-spacing:-1px}'
           . '#hd .tag{color:#777;margin-left:10px;font-size:12px}'
           . '#bd{display:flex;min-height:360px}'
           . '#menu{width:168px;background:#f3f3f3;border-right:1px solid #c7c7c7}'
           . '#menu a{display:block;padding:9px 14px;color:#333;text-decoration:none;border-bottom:1px solid #e2e2e2}'
           . '#menu a:hover{background:#c00;color:#fff}'
           . '#content{flex:1;padding:16px 22px}'
           . '#content h1{color:#c00;font-size:20px;border-bottom:1px solid #ddd;padding-bottom:6px;margin:0 0 12px}'
           . '#content h2{color:#c00;font-size:15px;margin:14px 0 6px}'
           . 'label{display:inline-block;min-width:88px;vertical-align:top}'
           . 'input,textarea{font:inherit;padding:5px;margin:3px 0;border:1px solid #aaa}'
           . 'input[type=text],input[type=password]{width:260px}textarea{width:400px;height:88px}'
           . 'button,input[type=submit],.btn{font:inherit;background:#c00;color:#fff;border:0;'
           . 'padding:6px 14px;margin:4px 0;cursor:pointer;text-decoration:none;display:inline-block}'
           . 'button.secondary,.btn.secondary{background:#777}'
           . 'pre{background:#f3f3f3;border:1px solid #ccc;padding:8px;overflow:auto}'
           . 'figcaption{font-size:11px;color:#777;margin-bottom:3px}'
           . 'ul.rows{list-style:none;padding:0;margin:0}ul.rows li{border-bottom:1px solid #eee;padding:9px 0}'
           . '.meta{color:#888;font-size:11px}'
           . '.callout{background:#fff8e6;border:1px solid #e9d8a6;padding:7px 10px;margin:10px 0}'
           . '.callout.err{background:#fdecea;border-color:#e0b4b4}.callout.ok{background:#eef8ee;border-color:#bcdcbc}'
           . '.pill{display:none}.field{margin:7px 0}'
           . '#ft{background:#f3f3f3;border-top:1px solid #c7c7c7;padding:8px 18px;color:#777;font-size:11px;text-align:center}'
           . '</style></head><body><div id="wrap">';
        echo '<div id="hd"><span class="logo">' . BRAND . '</span><span class="tag">internal tools</span></div>';
        echo '<div id="bd"><nav id="menu">';
        echo '<a href="/index.php">Home</a><a href="/search.php">Search</a><a href="/ticket.php">Support</a>';
        if ($u) {
            echo '<a href="/profile.php">Profile</a>';
            if (is_admin($u)) echo '<a href="/admin/tickets.php">Admin</a>';
            echo '<a href="/logout.php">Logout</a>';
        } else {
            echo '<a href="/login.php">Login</a><a href="/register.php">Register</a>';
        }
        echo '</nav><div id="content">';
        return;
    }

    echo '<link rel="stylesheet" href="/app-kit-bare.css">';
    echo '</head><body>';
    $brandHtml = 'Por<span>tal</span>';
    echo '<nav class="topbar"><a class="brand" href="/index.php">' . $brandHtml . '</a><ul>';
    echo $link('/search.php', 'Search', 'search.php');
    echo $link('/ticket.php', 'Support', 'ticket.php');
    if ($u) {
        echo $link('/profile.php', 'Profile', 'profile.php');
        if (is_admin($u)) echo $link('/admin/tickets.php', 'Admin', 'tickets.php');
        echo $link('/logout.php', 'Logout', 'logout.php');
    } else {
        echo $link('/login.php', 'Login', 'login.php');
        echo $link('/register.php', 'Register', 'register.php');
    }
    echo '</ul>' . $pill . '</nav><main>';
}

function page_foot() {
    if (IS_DEMO) {
        echo '</div></div>'   // #content, #bd
           . '<div id="ft">' . BRAND . ' internal portal — authorised security training only</div>'
           . '</div></body></html>';   // #wrap
        return;
    }
    echo '</main><footer class="foot"><span>Internal portal</span>'
       . '<span>authorised security training only</span></footer></body></html>';
}
