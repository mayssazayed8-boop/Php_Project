<style>
:root{
    --admin-bg:#eef2f7;
    --admin-surface:#ffffff;
    --admin-text:#0f172a;
    --admin-muted:#64748b;
    --admin-line:#e2e8f0;
    --admin-primary:#2563eb;
    --admin-primary-dark:#1d4ed8;
    --admin-soft:#eff6ff;
    --admin-shadow:0 18px 45px rgba(15,23,42,.09);
    --admin-shadow-lg:0 28px 70px rgba(15,23,42,.18);
}

body{
    background:
        radial-gradient(circle at top left, rgba(37,99,235,.12), transparent 34%),
        linear-gradient(180deg, #f8fafc 0%, var(--admin-bg) 100%);
    color:var(--admin-text);
}

nav{
    background:rgba(255,255,255,.92);
    border-bottom:1px solid rgba(226,232,240,.95);
    box-shadow:0 10px 30px rgba(15,23,42,.05);
}

nav h2{
    letter-spacing:.01em;
}

nav a{
    color:#475569;
    font-weight:700;
}

nav a:hover{
    color:var(--admin-primary);
}

.admin-dashboard,
.admin-page{
    width:92%;
    max-width:1220px;
    padding-top:34px;
}

.admin-hero,
.admin-page-header{
    position:relative;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.35);
}

.admin-hero{
    min-height:270px;
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:26px;
    padding:42px;
    margin-bottom:26px;
    border-radius:24px;
    color:white;
    background:
        linear-gradient(135deg, rgba(15,23,42,.95), rgba(30,64,175,.78)),
        url("https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1600") center/cover;
    box-shadow:var(--admin-shadow-lg);
}

.admin-hero:after{
    content:"";
    position:absolute;
    inset:auto -90px -140px auto;
    width:320px;
    height:320px;
    border-radius:50%;
    background:rgba(147,197,253,.22);
}

.admin-hero > *{
    position:relative;
    z-index:1;
}

.admin-hero h1{
    color:white;
    font-size:48px;
    line-height:1.04;
    margin:8px 0 12px;
    letter-spacing:0;
}

.admin-hero p{
    max-width:620px;
    color:rgba(255,255,255,.84);
    font-size:17px;
}

.admin-hero .btn{
    background:white;
    color:#1d4ed8;
    box-shadow:0 14px 28px rgba(15,23,42,.2);
}

.admin-kicker{
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:#2563eb;
    font-size:12px;
    font-weight:900;
    letter-spacing:.1em;
    text-transform:uppercase;
}

.admin-hero .admin-kicker{
    color:#bfdbfe;
}

.admin-stats-grid{
    display:grid;
    grid-template-columns:repeat(4, minmax(0, 1fr));
    gap:18px;
    margin-bottom:24px;
}

.admin-stat-card,
.admin-panel,
.admin-actions a,
.admin-page-header,
.admin-table-card{
    background:rgba(255,255,255,.96);
    border:1px solid var(--admin-line);
    box-shadow:var(--admin-shadow);
}

.admin-stat-card{
    position:relative;
    min-height:178px;
    padding:24px;
    border-radius:20px;
    color:var(--admin-text);
    text-decoration:none;
    transition:.22s ease;
}

.admin-stat-card:hover,
.admin-actions a:hover{
    transform:translateY(-4px);
    border-color:#bfdbfe;
    box-shadow:0 24px 55px rgba(15,23,42,.13);
}

.admin-stat-card h2{
    margin-top:36px;
    font-size:46px;
    line-height:1;
    letter-spacing:0;
}

.admin-stat-card p{
    margin-top:10px;
    color:var(--admin-muted);
    font-size:15px;
    font-weight:650;
}

.stat-icon{
    position:absolute;
    top:18px;
    right:18px;
    width:42px;
    height:42px;
    display:grid;
    place-items:center;
    border-radius:14px;
    background:linear-gradient(135deg, #dbeafe, #eff6ff);
    color:var(--admin-primary-dark);
    font-weight:900;
}

.admin-panel{
    padding:30px;
    margin-bottom:24px;
    border-radius:20px;
}

.panel-heading h2{
    margin-top:4px;
    font-size:28px;
}

.status-grid{
    display:grid;
    grid-template-columns:repeat(3, minmax(0, 1fr));
    gap:16px;
    margin-top:20px;
}

.status-item{
    padding:20px;
    border-radius:16px;
    background:#f8fafc;
    border:1px solid #eaf0f7;
}

.status-item span{
    display:block;
    color:var(--admin-muted);
    font-weight:800;
}

.status-item strong{
    display:block;
    margin-top:8px;
    font-size:32px;
}

.admin-actions{
    display:grid;
    grid-template-columns:repeat(3, minmax(0, 1fr));
    gap:16px;
}

.admin-actions a{
    padding:24px;
    border-radius:20px;
    color:var(--admin-text);
    text-decoration:none;
    transition:.22s ease;
}

.admin-actions strong,
.admin-actions span{
    display:block;
}

.admin-actions strong{
    margin-bottom:8px;
    font-size:18px;
}

.admin-actions span{
    color:var(--admin-muted);
    font-size:14px;
}

.admin-page-header{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:20px;
    margin-bottom:24px;
    padding:30px;
    border-radius:22px;
}

.admin-page-header h1{
    font-size:40px;
    margin:4px 0 6px;
    color:var(--admin-text);
}

.admin-page-header p{
    color:var(--admin-muted);
    font-size:16px;
}

.admin-count{
    min-width:138px;
    text-align:center;
    padding:20px;
    border-radius:18px;
    background:linear-gradient(135deg, #eff6ff, #dbeafe);
    color:#1d4ed8;
}

.admin-count strong{
    display:block;
    font-size:36px;
    line-height:1;
}

.admin-count span{
    display:block;
    margin-top:6px;
    font-size:13px;
    font-weight:800;
}

.admin-table-card{
    border-radius:22px;
    overflow:hidden;
}

.admin-table-scroll{
    overflow-x:auto;
}

.admin-table-card table{
    box-shadow:none;
    border-radius:0;
    margin:0;
}

.admin-table-card thead{
    background:#0f172a;
}

.admin-table-card th{
    padding:18px 16px;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:.06em;
}

.admin-table-card td{
    padding:18px 16px;
    vertical-align:middle;
}

.admin-table-card tbody tr:hover{
    background:#f8fafc;
}

.muted-text{
    color:var(--admin-muted);
}

.password-stars{
    font-size:18px;
    letter-spacing:.08em;
    color:var(--admin-text);
    font-weight:900;
}

.licence-thumb{
    width:104px;
    height:68px;
    object-fit:cover;
    border-radius:14px;
    border:1px solid var(--admin-line);
    background:#f8fafc;
}

.metric-pill,
.badge-admin{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:8px 12px;
    border-radius:999px;
    font-size:13px;
    font-weight:900;
}

.metric-pill{
    min-width:46px;
    background:var(--admin-soft);
    color:#1d4ed8;
}

.badge-pending{background:#fef3c7;color:#92400e;}
.badge-accepted,.badge-paid{background:#dcfce7;color:#166534;}
.badge-refused,.badge-unpaid{background:#fee2e2;color:#991b1b;}
.badge-cancelled{background:#e5e7eb;color:#374151;}

.table-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.table-actions .btn{
    padding:10px 14px;
    border-radius:11px;
    font-size:14px;
    box-shadow:none;
}

.admin-edit{
    max-width:760px;
}

.admin-edit form{
    max-width:760px;
    padding:34px;
    border:1px solid var(--admin-line);
    border-radius:24px;
    background:rgba(255,255,255,.97);
    box-shadow:var(--admin-shadow);
}

.admin-edit form h2{
    font-size:32px;
    color:var(--admin-text);
    margin-bottom:8px;
}

.admin-edit-subtitle{
    margin-bottom:24px;
    color:var(--admin-muted);
}

.admin-edit label{
    color:#334155;
    font-weight:800;
}

.admin-edit input,
.admin-edit select{
    border-radius:14px;
    border-color:var(--admin-line);
    background:#f8fafc;
}

.admin-edit input:focus,
.admin-edit select:focus{
    border-color:#93c5fd;
    box-shadow:0 0 0 4px rgba(37,99,235,.1);
}

.admin-edit-actions{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    margin-top:8px;
}

.licence-preview{
    width:100%;
    max-height:260px;
    object-fit:contain;
    border-radius:16px;
    border:1px solid var(--admin-line);
    background:#f8fafc;
}

.btn-primary{
    background:#2563eb;
}

.btn-danger{
    background:#dc2626;
}

@media(max-width:992px){
    .admin-stats-grid,
    .admin-actions{
        grid-template-columns:repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:700px){
    .admin-hero,
    .admin-page-header{
        align-items:flex-start;
        flex-direction:column;
        padding:26px;
    }

    .admin-hero h1,
    .admin-page-header h1{
        font-size:34px;
    }

    .admin-stats-grid,
    .status-grid,
    .admin-actions{
        grid-template-columns:1fr;
    }

    .admin-count{
        width:100%;
        text-align:left;
    }
}
</style>
