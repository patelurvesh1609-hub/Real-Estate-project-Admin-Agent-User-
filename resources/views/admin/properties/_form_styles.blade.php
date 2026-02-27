<style>
.row{ display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.col{ min-width:0; }
.lbl{ font-weight:900; font-size:13px; display:block; margin-bottom:6px; }
.inp{
    width:100%; padding:12px; border-radius:12px;
    border:1px solid #e2e8f0; background:rgba(255,255,255,.85); outline:none;
}
.inp:focus{ border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.16); }
.qa{
    display:inline-flex;align-items:center;gap:8px;
    padding:10px 12px;border-radius:12px;
    border:1px solid rgba(15,23,42,.10);
    background: rgba(255,255,255,.7);
    text-decoration:none;color:#0f172a;
    font-weight:800;cursor:pointer;
}
.qa:hover{ border-color: rgba(37,99,235,.30); }
@media(max-width:900px){ .row{ grid-template-columns:1fr; } }
.preview{
    width:160px;height:120px;object-fit:cover;border-radius:14px;border:1px solid #e2e8f0;
}
</style>
