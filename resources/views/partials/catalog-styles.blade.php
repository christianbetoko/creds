<style>
    .ct-card{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px;display:flex;flex-direction:column;gap:10px;height:100%;transition:transform .25s,box-shadow .25s}
    .ct-card:hover{transform:translateY(-4px);box-shadow:0 14px 34px rgba(7,40,100,.12)}
    .ct-card h3{font-size:20px;margin:0}
    .ct-card h3 a{color:var(--rs-title-primary)}
    .ct-card p{color:#000}
    .ct-card img.ct-thumb{width:100%;height:170px;object-fit:cover;border-radius:var(--cx-r-sm)}
    .ct-meta{font-size:13px;color:var(--rs-text-secondary);display:flex;gap:12px;flex-wrap:wrap}
    .ct-tag{background:rgba(7,40,100,.08);color:var(--rs-theme-blue);border-radius:var(--cx-r-pill);font-size:12px;font-weight:600;padding:3px 12px;align-self:flex-start}
    .ct-status{border-radius:var(--cx-r-pill);font-size:12px;font-weight:700;padding:3px 12px;align-self:flex-start;background:#e6f6ec;color:#116a2e}
    .ct-status.muted{background:#f1f1f1;color:#555}
    .ct-status.soon{background:#fff4dc;color:#7a5200}
    .ct-num{font-family:var(--rs-ff-title);font-size:42px;font-weight:700;color:rgba(0,58,101,.15);line-height:1}
    .ct-bar{display:flex;justify-content:center;margin:30px 0 18px}
    .ct-bar input{border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-pill);padding:11px 20px;background:#fff;min-width:260px;flex:1;max-width:420px}
    .ct-nav{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:34px}
    .ct-nav a,.ct-nav button{border:1px solid var(--rs-border-primary);background:#fff;border-radius:var(--cx-r-pill);padding:8px 18px;font-size:14px;color:var(--rs-title-primary);transition:.2s}
    .ct-nav a.active,.ct-nav a:hover,.ct-nav button.active,.ct-nav button:hover{background:var(--rs-theme-blue);color:#fff;border-color:var(--rs-theme-blue)}
    .ct-card .cp-link{margin-top:auto;padding:6px 0 0;background:none;border:0;justify-content:flex-start}
    .ct-card .cp-link:hover{background:none;color:var(--rs-theme-green-two)}
    .ct-side{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px;position:sticky;top:100px}
    .ct-side ul{list-style:none;padding:0;margin:0 0 18px;display:flex;flex-direction:column;gap:14px}
    .ct-side li{display:flex;gap:12px;font-size:15px;color:#000}
    .ct-side li i{color:var(--rs-theme-blue);font-size:20px}
    .ct-share a{display:inline-flex;width:40px;height:40px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;align-items:center;justify-content:center;margin-right:8px;font-size:18px}
    .ct-prose h3{font-size:24px;margin:28px 0 10px;color:var(--rs-theme-blue)}
    .ct-prose p{color:#000;white-space:pre-line}
</style>
