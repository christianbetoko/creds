<style>
    .cp-eyebrow{display:inline-block;font-size:13px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--rs-theme-green-two);margin-bottom:12px}
    .cp-eyebrow::before{content:"";display:inline-block;width:28px;height:2px;background:var(--rs-theme-green-two);vertical-align:middle;margin-right:10px}
    .cp-title{font-family:var(--rs-ff-title);color:var(--rs-theme-blue);font-weight:700;line-height:1.2}
    .cp-photo{position:relative;padding:0 0 28px 28px}
    .cp-photo::before{content:"";position:absolute;left:0;bottom:0;width:70%;height:70%;border-radius:var(--cx-r-md);background:var(--rs-theme-green-two);opacity:.15}
    .cp-photo img{position:relative;width:100%;border-radius:var(--cx-r-md);box-shadow:0 20px 45px rgba(0,58,101,.18);object-fit:cover}
    .cp-badge{position:absolute;right:-8px;bottom:0;background:var(--rs-theme-blue);color:#fff;border-radius:var(--cx-r-sm);padding:16px 22px;box-shadow:0 14px 30px rgba(0,58,101,.3);max-width:230px}
    .cp-badge strong{display:block;font-family:var(--rs-ff-title);font-size:26px;line-height:1.1}
    .cp-badge span{font-size:13px;opacity:.85}
    .cp-info{display:flex;gap:14px;align-items:flex-start;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-sm);padding:18px;height:100%;transition:.25s}
    .cp-info:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(0,58,101,.12)}
    .cp-icon{flex:0 0 46px;height:46px;border-radius:var(--cx-r-sm);display:flex;align-items:center;justify-content:center;background:rgba(21,166,86,.12);color:var(--rs-theme-green-two);font-size:22px}
    .cp-info h3{font-size:13px;text-transform:uppercase;letter-spacing:.08em;color:var(--rs-text-secondary);margin:0 0 4px}
    .cp-info p{margin:0;color:var(--rs-title-primary);font-weight:500;word-break:break-word}
    .cp-band{position:relative;background:var(--rs-theme-blue);color:#fff;overflow:hidden}
    .cp-band::after{content:"";position:absolute;right:-120px;top:-120px;width:360px;height:360px;border-radius:50%;background:rgba(255,255,255,.05)}
    .cp-band .cp-title{color:#fff}
    .cp-band > .container > p,.cp-band .text-center > p,.cp-band .cp-quote,.cp-band blockquote,.cp-band h1,.cp-band h2,.cp-band h3,.cp-band h4{color:#fff}
    .cp-band > .container > p,.cp-band .text-center > p{opacity:.92}
    .cp-card{position:relative;height:100%;border-radius:var(--cx-r-md);padding:34px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14)}
    .cp-card .cp-icon{background:var(--rs-theme-green-two);color:#fff;margin-bottom:18px;width:56px;height:56px;font-size:26px}
    .cp-card.cp-card-light{background:#fff;border:1px solid var(--rs-border-primary);padding:24px}
    .cp-card.cp-card-light p,.cp-card.cp-card-light h3,.cp-card.cp-card-light h4,.cp-card.cp-card-light h5,.cp-card.cp-card-light li,.cp-card.cp-card-light strong,.cp-card.cp-card-light .small{color:#000}
    .cp-card.cp-card-light .cp-icon{margin-bottom:14px}
    .cp-card p{color:#fff}
    .cp-card h3,.cp-card h4,.cp-card li{color:#fff}
    .cp-cta p,.cp-cta li{color:#fff}
    .cp-card a{color:#fff;font-weight:600;text-decoration:underline;text-underline-offset:4px}
    .cp-value{position:relative;height:100%;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-md);padding:28px;overflow:hidden;transition:.25s}
    .cp-value:hover{transform:translateY(-6px);box-shadow:0 18px 36px rgba(0,58,101,.14);border-color:var(--rs-theme-green-two)}
    .cp-value .cp-num{position:absolute;right:18px;top:6px;font-family:var(--rs-ff-title);font-size:64px;font-weight:700;color:rgba(0,58,101,.06)}
    .cp-value h3{font-size:20px;color:var(--rs-theme-blue);margin:16px 0 8px}
    .cp-value p{margin:0;color:var(--rs-text-secondary)}
    .cp-link{display:flex;align-items:center;justify-content:space-between;gap:10px;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-sm);padding:16px 18px;font-weight:600;color:var(--rs-theme-blue);transition:.25s}
    .cp-link:hover{background:var(--rs-theme-blue);color:#fff}
    .cp-cta{background:linear-gradient(135deg,var(--rs-theme-blue),var(--rs-theme-cyan));border-radius:var(--cx-r-lg);color:#fff;padding:48px}
    .cp-cta h2{color:#fff}
    .cp-btn{display:inline-flex;align-items:center;gap:8px;padding:14px 26px;border-radius:var(--cx-r-pill);font-weight:600;transition:.25s}
    .cp-btn-primary{background:var(--cx-green);color:#fff}
    .cp-btn-primary:hover{background:var(--cx-green-hover);color:#fff;transform:translateY(-2px);box-shadow:0 14px 28px -16px rgba(21,166,86,.85)}
    .cp-btn-outline{border:2px solid var(--rs-theme-blue);color:var(--rs-theme-blue)}
    .cp-btn-outline:hover{background:var(--rs-theme-blue);color:#fff}
    .cp-quote{position:relative;font-family:var(--rs-ff-title);font-size:28px;line-height:1.4;color:var(--rs-theme-blue);font-weight:600;padding:8px 0 8px 28px;border-left:5px solid var(--rs-theme-green-two);margin:0 0 20px}
    .cp-axis{position:relative;height:100%;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-md);padding:26px 24px 24px;overflow:hidden;transition:.25s}
    .cp-axis::before{content:"";position:absolute;left:0;top:0;height:4px;width:100%;background:linear-gradient(90deg,var(--rs-theme-green-two),var(--rs-theme-light-cyan))}
    .cp-axis:hover{transform:translateY(-6px);box-shadow:0 18px 36px rgba(0,58,101,.14)}
    .cp-axis .cp-num{font-family:var(--rs-ff-title);font-size:44px;font-weight:700;color:rgba(0,58,101,.12);line-height:1}
    .cp-axis h3{font-size:18px;color:var(--rs-theme-blue);margin:10px 0 0;line-height:1.35}
    .cp-chip{display:flex;align-items:center;gap:12px;height:100%;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-sm);padding:16px 18px;color:var(--rs-title-primary);font-weight:500;transition:.25s}
    .cp-chip b{flex:0 0 34px;height:34px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px}
    .cp-chip:hover{border-color:var(--rs-theme-green-two);box-shadow:0 12px 26px rgba(0,58,101,.1)}
    .cp-list{list-style:none;margin:0;padding:0}
    .cp-list li{display:flex;gap:10px;padding:7px 0;color:var(--rs-text-primary)}
    .cp-list li::before{content:"\eb7b";font-family:remixicon;color:var(--rs-theme-green-two);flex:0 0 auto}
    .cp-list--2col{columns:2;column-gap:40px}
    .cp-list--2col li{break-inside:avoid}
    @media (max-width:767px){.cp-list--2col{columns:1}}
    .cp-obj{height:100%;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-md);padding:30px;box-shadow:0 10px 30px rgba(0,58,101,.06)}
    .cp-obj h3{font-size:22px;color:var(--rs-theme-blue);margin:16px 0 12px}
    .cp-timeline{position:relative;padding-left:34px}
    .cp-timeline::before{content:"";position:absolute;left:9px;top:6px;bottom:6px;width:3px;background:linear-gradient(var(--rs-theme-green-two),var(--rs-theme-light-cyan));border-radius:3px}
    .cp-step{position:relative;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-md);padding:22px 26px;margin-bottom:22px}
    .cp-step::before{content:"";position:absolute;left:-34px;top:26px;width:21px;height:21px;border-radius:50%;background:#fff;border:5px solid var(--rs-theme-green-two)}
    .cp-step .cp-date{display:inline-block;background:rgba(21,166,86,.12);color:var(--rs-theme-green-two);font-weight:700;font-size:13px;border-radius:var(--cx-r-pill);padding:4px 14px;margin-bottom:8px}
    .cp-step h3{font-size:20px;color:var(--rs-theme-blue);margin:0 0 6px}
    .cp-step p{margin:0;color:var(--rs-text-secondary)}
    .cp-soft{background:var(--cx-soft);padding-top:64px}
    .cp-empty{color:var(--rs-text-secondary);font-style:italic}
    .cp-member{position:relative;height:100%;background:#fff;border:1px solid var(--rs-border-primary,var(--cx-border));border-radius:var(--cx-r-sm);box-shadow:0 4px 30px rgba(0,0,0,.06);padding:30px 24px 28px;text-align:center;transition:.35s;overflow:hidden}
    .cp-member::before{content:"";position:absolute;left:0;top:0;width:100%;height:5px;background:linear-gradient(90deg,var(--rs-theme-green-two),var(--rs-theme-light-cyan))}
    .cp-member:hover{transform:translateY(-8px);box-shadow:0 22px 44px rgba(0,58,101,.16)}
    .cp-member-photo{position:relative;width:78%;max-width:220px;aspect-ratio:1/1;margin:0 auto 22px;border-radius:50%;padding:6px;border:2px dashed rgba(21,166,86,.55)}
    .cp-member-photo>img,.cp-member-photo>.cp-member-initials{width:100%;height:100%;border-radius:50%}
    .cp-member-photo>img{object-fit:cover;object-position:top center;transition:.5s}
    .cp-member:hover .cp-member-photo>img{transform:scale(1.05)}
    .cp-member-initials{display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--rs-theme-blue),var(--rs-theme-cyan));font-family:var(--rs-ff-title);font-size:54px;font-weight:700;color:#fff}
    .cp-member-body h3{font-size:20px;color:var(--rs-theme-blue);margin:0 0 6px}
    .cp-member-role{display:inline-block;background:rgba(21,166,86,.12);color:var(--rs-theme-green-two);font-weight:600;font-size:13px;border-radius:var(--cx-r-pill);padding:4px 14px;margin-bottom:8px}
    .cp-member-meta{margin:0 0 4px;font-size:14px;color:var(--rs-text-secondary)}
    .cp-member-bio{margin:10px 0 0;font-size:14px}
    .cp-member-social{list-style:none;margin:16px 0 0;padding:14px 0 0;border-top:1px solid var(--cx-soft);display:flex;justify-content:center;gap:8px;flex-wrap:wrap}
    .cp-member-social a{width:36px;height:36px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:16px;transition:.3s}
    .cp-member-social a:hover{background:var(--rs-theme-green-two);transform:translateY(-3px)}
    @media (max-width:767px){.cp-badge{position:relative;right:auto;margin-top:-20px}.cp-cta{padding:30px}.cp-quote{font-size:22px}}
</style>
