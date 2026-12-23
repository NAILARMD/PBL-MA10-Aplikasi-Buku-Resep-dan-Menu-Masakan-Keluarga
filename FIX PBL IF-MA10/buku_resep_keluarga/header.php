<?php
if (!isset($judul_halaman)) {
    $judul_halaman = 'Buku Resep Keluarga';
}

if (!isset($halaman)) {
    $halaman = 'beranda';
}

include_once 'functions.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul_halaman) ?> — Buku Resep Keluarga</title>
    <style>
* {
    box-sizing:border-box
}
body {
    margin:0;
    background:#fff;
    color:#111;
    font:13px Arial,Helvetica,sans-serif
}
.topbar {
    height:50px;
    background:#eee;
    border-bottom:1px solid #666;
    display:flex;
    align-items:center;
    padding:0 13px;
    gap:30px;
    position:sticky;
    top:0;
    z-index:10
}
.brand {
    display:flex;
    align-items:center;
    gap:8px;
    min-width:315px;
    color:#111;
    text-decoration:none;
    font-size:14px;
    font-weight:bold
}
.brand small {
    display:none
}
.logo-box {
    width:30px;
    height:30px;
    overflow:hidden;
    border:1px solid #bbb;
    border-radius:4px;
    background:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    flex:none
}
.logo-box img {
    width:100%;
    height:100%;
    object-fit:cover
}
.global-search {
    height:32px;
    max-width:321px;
    flex:1;
    position:relative
}
.global-search input {
    width:100%;
    height:100%;
    padding:5px 28px 5px 9px;
    border:1px solid #999;
    background:white;
    border-radius:0;
    font:12px Arial
}
.global-search button {
    position:absolute;
    right:4px;
    top:3px;
    border:0;
    background:none;
    color:#555;
    font-size:17px
}
.profile {
    margin-left:auto;
    border:1px solid #999;
    background:#f5f5f5;
    border-radius:5px;
    padding:7px 22px;
    font-size:12px
}
.layout {
    display:flex;
    min-height:calc(100vh - 50px)
}
.sidebar {
    width:181px;
    flex:none;
    background:#f5f5f5;
    border-right:1px solid #666;
    padding:12px
}
.side-label {
    font-size:11px;
    font-weight:bold;
    color:#666;
    margin:0 0 9px 2px
}
.nav-link {
    display:block;
    color:#111;
    text-decoration:none;
    border:1px solid #aaa;
    border-radius:6px;
    background:#f5f5f5;
    padding:9px 12px;
    margin-bottom:9px;
    font-size:12px;
    text-align:center
}
.nav-link.active {
    background:#dceafd;
    border-color:#618bd0;
    font-weight:bold
}
.side-note {
    display:none
}
.content {
    padding:18px 30px 25px;
    width:calc(100% - 181px);
    max-width:none;
    margin:0
}
.section-head,.page-heading {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin:0 0 16px
}
.home-title {
    margin-bottom:16px
}
.home-title h1,.page-heading h1 {
    font-size:21px;
    margin:0;
    font-weight:700
}
.section-head h2 {
    font-size:14px;
    margin:0
}
.page-heading p {
    display:none
}
.eyebrow {
    display:none
}
.inline-form {
    display:flex;
    align-items:center;
    gap:8px
}
.inline-form input {
    height:32px;
    width:160px;
    padding:6px 9px;
    border:1px solid #aaa;
    border-radius:3px;
    font:12px Arial
}
.btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:31px;
    padding:7px 14px;
    border:1px solid transparent;
    border-radius:5px;
    text-decoration:none;
    font:12px Arial;
    color:#111;
    cursor:pointer;
    background:#f5f5f5;
    white-space:nowrap
}
.btn-primary {
    background:#dceafd;
    border-color:#618bd0;
    color:#111
}
.btn-soft {
    background:#f5f5f5;
    border-color:#aaa
}
.btn-danger,.btn-outline-danger {
    background:#f7d0d0;
    border-color:#df6262;
    color:#111
}
.btn-small {
    min-height:26px;
    padding:5px 10px;
    font-size:11px
}
.category-grid {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:18px
}
.category-card {
    border:1px solid #777;
    background:#fff;
    min-height:91px;
    padding:12px 10px 7px;
    text-align:center;
    border-radius:0;
    box-shadow:none;
    display:flex;
    flex-direction:column;
    justify-content:space-between
}
.category-link {
    color:inherit;
    text-decoration:none
}
.category-card h3 {
    font-size:12px;
    margin:4px 0 2px
}
.category-card p {
    font-size:11px;
    margin:0
}
.category-actions {
    display:flex;
    justify-content:center;
    gap:7px
}
.category-actions form {
    margin:0
}
.category-actions .btn {
    min-width:68px
}
.favorite-head {
    margin-top:32px
}
.recipe-grid {
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:18px 24px
}
.recipe-card {
    position:relative;
    min-height:186px;
    border:1px solid #777;
    border-radius:0;
    background:#fff;
    padding:13px 11px;
    box-shadow:none;
    display:flex;
    flex-direction:column;
    justify-content:space-between
}
.recipe-card:before,.card-mark {
    display:none
}
.recipe-card h3 {
    font-size:13px;
    margin:5px 0 2px;
    color:#111
}
.recipe-card p {
    font-size:12px;
    margin:2px 0;
    color:#222
}
.recipe-info {
    position:relative
}
.pill {
    display:inline-block;
    background:#eaf2fc;
    color:#315f99;
    border-radius:12px;
    padding:4px 8px;
    font-size:10px
}
.star {
    position:absolute;
    right:8px;
    top:6px;
    z-index:1
}
.icon-btn {
    width:27px;
    height:25px;
    padding:0;
    background:#f5f5f5;
    border:1px solid #aaa;
    border-radius:4px;
    font-size:15px;
    line-height:1;
    cursor:pointer;
    color:#111
}
.card-actions {
    display:flex;
    gap:7px;
    margin-top:auto;
    padding-top:14px
}
.card-actions .btn {
    flex:1
}
.card-actions form {
    display:flex;
    flex:1;
    margin:0
}
.card-actions form button {
    width:100%
}
.favorite-card {
    min-height:131px;
    align-items:flex-start;
    padding:17px 19px
}
.favorite-card>div {
    text-align:center;
    width:100%
}
.favorite-card>.btn {
    width:92px
}
.favorite-label {
    font-weight:bold!important
}
.page-heading {
    margin-bottom:17px
}
.back-link {
    display:inline-block;
    color:#345f97;
    text-decoration:none;
    font-size:12px;
    margin-bottom:15px
}
.toolbar {
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:14px
}
.search-box {
    height:33px;
    max-width:350px;
    flex:1;
    position:relative
}
.search-box span {
    display:none
}
.search-box input,.toolbar select {
    width:100%;
    height:100%;
    border:1px solid #aaa;
    border-radius:4px;
    background:#fff;
    padding:6px 9px;
    font:12px Arial
}
.toolbar select {
    width:auto;
    min-width:150px
}
.list-meta {
    display:flex;
    justify-content:space-between;
    color:#6c7785;
    font-size:11px;
    margin:8px 0
}
.empty {
    border:1px dashed #9aabc1;
    background:#f9fbfe;
    padding:18px;
    text-align:center;
    color:#66778c;
    font-size:12px;
    grid-column:1/-1
}
.form-main {
    display:grid;
    grid-template-columns:minmax(320px,1fr) minmax(320px,1fr);
    gap:18px;
    max-width:1000px
}
.panel {
    border:0;
    background:white;
    border-radius:0;
    padding:0;
    box-shadow:none
}
.panel h2 {
    font-size:15px;
    margin:0 0 15px
}
.panel-stack {
    display:grid;
    gap:22px;
    align-content:start
}
.field {
    display:block;
    font-size:12px;
    margin-bottom:13px
}
.field input,.field select,.field textarea {
    display:block;
    width:100%;
    margin-top:6px;
    padding:7px;
    border:1px solid #999;
    border-radius:0;
    font:12px Arial
}
.field textarea {
    resize:vertical
}
.two-fields {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px
}
.check {
    font-size:12px;
    display:flex;
    align-items:center;
    gap:6px
}
.check input {
    accent-color:#4d7fbd
}
.panel-title {
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:10px
}
.panel-title h2 {
    margin:0
}
.panel-icon {
    display:none
}
.ingredient-row {
    display:grid;
    grid-template-columns:1.3fr .7fr .8fr 25px;
    gap:6px;
    margin-bottom:7px
}
.ingredient-row input,.step-row textarea {
    width:100%;
    min-width:0;
    padding:7px;
    border:1px solid #999;
    border-radius:0;
    font:12px Arial
}
.remove {
    border:0;
    background:none;
    color:#a33;
    font-size:18px;
    cursor:pointer
}
.step-row {
    display:grid;
    grid-template-columns:27px 1fr 25px;
    gap:8px;
    margin-bottom:7px;
    align-items:start
}
.step-number {
    width:25px;
    height:25px;
    border:1px solid #aaa;
    text-align:center;
    padding-top:4px;
    font-size:11px
}
.step-row textarea {
    resize:vertical
}
.form-actions {
    grid-column:1/-1;
    display:flex;
    gap:8px;
    margin-top:0
}
.form-actions .btn {
    min-width:100px
}
.detail-hero {
    display:grid;
    grid-template-columns:220px 1fr;
    gap:22px;
    border:1px solid #777;
    padding:15px;
    margin-bottom:16px
}
.detail-art {
    height:175px;
    background:#eaf2fc;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:65px;
    position:relative
}
.detail-art span {
    position:absolute;
    bottom:8px;
    font-size:9px;
    letter-spacing:1px;
    color:#55749c
}
.detail-copy h1 {
    font-size:22px;
    margin:10px 0
}
.detail-copy>p {
    font-size:12px;
    color:#4d5e72
}
.detail-stats {
    display:flex;
    gap:18px;
    font-size:12px;
    margin:12px 0
}
.detail-actions {
    display:flex;
    gap:7px;
    flex-wrap:wrap
}
.detail-columns {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px
}
.detail-columns .panel h2 {
    font-size:15px
}
.ingredient-detail {
    display:flex;
    gap:10px;
    padding:9px 0;
    border-bottom:1px solid #ddd;
    font-size:12px
}
.ingredient-detail b {
    margin-left:auto
}
.ingredient-dot {
    color:#4d7fbd;
    font-size:18px
}
.instruction {
    display:flex;
    gap:10px;
    padding:5px 0
}
.instruction>span {
    width:25px;
    height:25px;
    background:#dceafd;
    text-align:center;
    padding-top:5px;
    font-size:11px
}
.instruction p {
    margin:3px 0;
    font-size:12px
}
.stats-grid {
    display:none
}
.report-panel {
    margin-bottom:20px;
    padding:0;
    border:0;
    box-shadow:none
}
.report-panel h2 {
    margin:0 0 8px;
    font-size:14px
}
.report-panel:first-of-type {
    position:relative
}
.report-panel:first-of-type .table-wrap {
    max-width:471px
}
.report-panel:first-of-type:after {
    content:'Alur laporan: Filter kategori → Tabel rekap → Total';
    position:absolute;
    left:512px;
    top:124px;
    font-size:11px;
    font-style:italic;
    color:#666;
    white-space:nowrap
}
.report-panel:last-of-type {
    margin-top:36px
}
.report-panel:last-of-type:after {
    content:'Semua angka dihitung dari data aplikasi, bukan diketik manual. Jika tidak ada data, tampil “Data tidak ditemukan”.';
    display:block;
    margin-top:28px;
    font-size:11px;
    color:#666;
    font-style:italic
}
.table-wrap {
    overflow:auto;
    border:1px solid #777;
    border-radius:0
}
table {
    width:100%;
    border-collapse:collapse;
    font-size:12px
}
th,td {
    border:1px solid #777;
    padding:6px 9px
}
th {
    text-align:center;
    background:#e1e1e1;
    color:#111;
    font-weight:bold
}
td {
    color:#111;
    text-align:center
}
tbody tr:last-child td {
    border-bottom:1px solid #777
}
.total-row td {
    background:#fff2cc;
    font-weight:bold;
    color:#111
}
.table-link {
    color:#315f99
}
.muted {
    color:#777
}
.alert {
    background:#e5f2ff;
    border:1px solid #8eadd3;
    padding:9px 12px;
    margin:0 0 12px;
    font-size:12px
}
.footer {
    padding:25px 0 4px;
    text-align:center;
    color:#6d7886;
    font-size:11px
}
.footer span {
    color:#527eaf
}
.detail-heading-row {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    margin-bottom:15px
}
.detail-heading-row h1 {
    font-size:21px;
    margin:0
}
.detail-heading-actions {
    display:flex;
    gap:8px
}
.detail-favorite-row {
    display:flex;
    justify-content:flex-end;
    margin:-1px 10px 10px 0
}
.detail-favorite-row .btn {
    min-width:200px
}
.recipe-summary h2 {
    font-size:19px;
    margin:0 0 10px
}
.recipe-summary p {
    font-size:13px;
    margin:0 0 14px
}
.recipe-description {
    border:1px solid #777;
    min-height:62px;
    padding:13px 10px;
    margin-bottom:18px;
    font-size:12px
}
.detail-tables {
    grid-template-columns:1fr 1fr;
    gap:30px
}
.detail-tables section h2 {
    font-size:14px;
    margin:0 0 7px
}
.detail-tables .table-wrap {
    max-width:none
}
.detail-tables table {
    table-layout:auto
}
.detail-tables th,.detail-tables td {
    padding:6px 8px
}
.detail-tables .step-col {
    width:50px
}
.detail-bottom-row {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:28px;
    align-items:start;
    margin-top:6px
}
.detail-notice:not(:empty) {
    min-height:45px;
    padding:14px 10px;
    background:#d8ead8;
    border:1px solid #77b76f;
    text-align:center;
    font-size:12px
}
.delete-confirm {
    width:min(100%,331px);
    justify-self:center;
    text-align:center;
    background:#fffbe9;
    border:1px dashed #777;
    padding:18px 16px;
    font-size:12px
}
.delete-confirm[hidden] {
    display:none
}
.delete-confirm p {
    margin:6px 0 18px
}
.confirm-actions {
    display:flex;
    justify-content:center;
    gap:16px
}
.confirm-actions form {
    margin:0
}
.confirm-actions .btn {
    min-width:130px
}
.home-heading {
    padding:14px 17px;
    background:linear-gradient(105deg,#f5f8ff,#fffaf0);
    border-left:4px solid #6d91bd;
    border-radius:7px;
    margin-bottom:23px
}
.home-heading h1 {
    margin-bottom:4px
}
.home-heading p {
    display:block;
    color:#727f8d;
    font-size:12px;
    margin:0
}
.section-kicker {
    display:block;
    color:#7d91aa;
    font-size:10px;
    letter-spacing:1.3px;
    font-weight:bold;
    margin-bottom:5px
}
.home-section {
    margin-bottom:28px
}
.home-section .section-head {
    margin-bottom:12px
}
.home-favorites .favorite-card {
    background:linear-gradient(135deg,#fff 0%,#fff 75%,#f7f9fd 100%);
    border-radius:8px;
    box-shadow:0 3px 12px rgba(45,69,100,.07)
}
.favorite-card-copy {
    position:relative
}
.favorite-card-copy h3 {
    margin-top:8px
}
.favorite-card:after {
    content:'✿';
    position:absolute;
    right:16px;
    top:13px;
    color:#d2a76f;
    font-size:20px;
    opacity:.7
}
.all-recipes-section {
    padding-top:3px
}
.all-recipes-section .section-head {
    border-bottom:1px solid #e5e9ef;
    padding-bottom:9px
}
.category-page-heading {
    margin-bottom:20px
}
.category-page-heading .eyebrow {
    display:block;
    color:#8498b2;
    font-size:10px;
    letter-spacing:1px;
    margin-bottom:5px
}
.category-page-heading p {
    display:block;
    color:#718096;
    font-size:12px
}
.category-page-grid .category-card {
    min-height:170px;
    border-radius:9px;
    background:linear-gradient(160deg,#fff,#fbfcff);
    box-shadow:0 3px 12px rgba(45,69,100,.06);
    padding:14px
}
.category-illustration {
    width:36px;
    height:36px;
    margin:0 auto 5px;
    border-radius:50%;
    background:#eef4fc;
    color:#6587b1;
    display:grid;
    place-items:center;
    font-size:19px
}
.category-page-grid .category-card h3 {
    font-size:14px
}
.category-page-grid .category-card p {
    color:#7c8999
}
.category-page-grid .category-actions {
    margin-top:10px
}
.category-page-grid .category-actions .btn {
    min-width:75px
}
.text-link {
    color:#4b6e98;
    text-decoration:none;
    font-size:12px
}
.empty {
    border-radius:8px;
    background:#fbfcfe
}
@media(max-width:760px) {
    .detail-heading-actions {
        gap:5px
    }
    .detail-heading-actions .btn {
        padding:6px 9px
    }
    .detail-tables {
        grid-template-columns:1fr
    }
    .detail-bottom-row {
        grid-template-columns:1fr
    }
    .delete-confirm {
        justify-self:start
    }
    .detail-favorite-row .btn {
        min-width:0;
        width:100%
    }
    .detail-favorite-row {
        margin-right:0
    }
    .report-panel:first-of-type:after {
        position:static;
        display:block;
        margin:12px 0;
        white-space:normal
    }
    .report-panel:last-of-type {
        margin-top:22px
    }
    .topbar {
        gap:10px;
        padding:0 10px
    }
    .brand {
        min-width:180px
    }
    .sidebar {
        width:155px
    }
    .content {
        width:calc(100% - 155px);
        padding:17px 15px
    }
    .category-grid {
        grid-template-columns:repeat(2,minmax(0,1fr))
    }
    .recipe-grid {
        grid-template-columns:repeat(2,minmax(0,1fr))
    }
    .form-main {
        grid-template-columns:1fr
    }
    .form-actions {
        grid-column:auto
    }
}
@media(max-width:560px) {
    .topbar {
        height:auto;
        min-height:50px;
        flex-wrap:wrap;
        padding:8px 10px
    }
    .brand {
        min-width:0;
        flex:1;
        font-size:12px
    }
    .logo-box {
        width:28px;
        height:28px
    }
    .profile {
        padding:6px 8px;
        font-size:10px
    }
    .global-search {
        order:3;
        flex-basis:100%;
        max-width:none
    }
    .layout {
        display:block
    }
    .sidebar {
        width:100%;
        display:flex;
        gap:5px;
        padding:7px;
        border-right:0;
        border-bottom:1px solid #aaa
    }
    .side-label {
        display:none
    }
    .nav-link {
        flex:1;
        margin:0;
        padding:8px 3px
    }
    .content {
        width:100%;
        padding:14px 11px
    }
    .category-grid {
        gap:8px
    }
    .category-card {
        min-height:86px
    }
    .recipe-grid {
        grid-template-columns:1fr;
        gap:10px
    }
    .recipe-card {
        min-height:150px
    }
    .section-head {
        align-items:flex-start
    }
    .inline-form input {
        width:115px
    }
    .toolbar {
        flex-wrap:wrap
    }
    .search-box {
        flex-basis:100%;
        max-width:none
    }
    .toolbar select {
        flex:1
    }
    .detail-hero {
        grid-template-columns:1fr
    }
    .detail-art {
        height:140px
    }
    .detail-columns {
        grid-template-columns:1fr
    }
    .stats-grid {
        gap:6px
    }
    .two-fields {
        grid-template-columns:1fr 1fr
    }
}
/* Palet warna keluarga: hanya override warna, tanpa mengubah tata letak. */
:root {
    --palette-cream:#FFF8EE;
    --palette-terracotta:#C8553D;
    --palette-olive:#6B8E4E;
    --palette-butter:#F2C14E;
    --palette-brown:#3B2A20
}
body {
    background:var(--palette-cream);
    color:var(--palette-brown)
}
.topbar {
    background:var(--palette-terracotta);
    border-bottom-color:#a84331
}
.brand,.brand:hover {
    color:var(--palette-cream)
}
.logo-box {
    background:var(--palette-cream);
    border-color:#e7c5b7
}
.global-search input {
    background:var(--palette-cream);
    border-color:#e7c5b7;
    color:var(--palette-brown)
}
.global-search button {
    color:var(--palette-terracotta)
}
.profile {
    background:var(--palette-cream);
    border-color:#e7c5b7;
    color:var(--palette-brown)
}
.sidebar {
    background:#fbefdf;
    border-right-color:#ddc8b3
}
.side-label {
    color:var(--palette-brown)
}
.nav-link {
    background:var(--palette-cream);
    border-color:#dfcdb9;
    color:var(--palette-brown)
}
.nav-link.active {
    background:var(--palette-terracotta);
    border-color:var(--palette-terracotta);
    color:#fff8ee
}
.content {
    background:var(--palette-cream);
    color:var(--palette-brown)
}
.home-heading {
    background:linear-gradient(105deg,#f8eadb,#fff8ee);
    border-left-color:var(--palette-terracotta)
}
.home-heading h1,.page-heading h1,.section-head h2 {
    color:var(--palette-terracotta)
}
.recipe-card h3,.category-card h3,.panel h2 {
    color:var(--palette-brown)
}
.btn-primary {
    background:var(--palette-terracotta);
    border-color:var(--palette-terracotta);
    color:#fff8ee
}
.btn-soft {
    background:#edf1e8;
    border-color:var(--palette-olive);
    color:var(--palette-olive)
}
.btn-danger,.btn-outline-danger {
    background:#f8e5dd;
    border-color:var(--palette-terracotta);
    color:#9f3f2e
}
.inline-form input,.search-box input,.toolbar select,.field input,.field select,.field textarea,.ingredient-row input,.step-row textarea {
    background:#fffdf9;
    border-color:#dbc8b4;
    color:var(--palette-brown)
}
.pill {
    background:var(--palette-butter);
    color:var(--palette-brown)
}
.icon-btn {
    background:#fff8ee;
    border-color:#d8bd79;
    color:#9a7020
}
.favorite-label {
    color:var(--palette-olive)!important
}
.favorite-card:after,.star {
    color:var(--palette-butter)
}
.category-illustration {
    background:#edf1e8;
    color:var(--palette-olive)
}
.category-card,.recipe-card {
    background:#fffdf9;
    border-color:#ddcbb8
}
.category-page-grid .category-card {
    background:linear-gradient(160deg,#fffdf9,#fbefdf)
}
.section-kicker,.eyebrow {
    color:var(--palette-olive)
}
.table-wrap {
    border-color:#b99f83
}
th {
    background:#f7e8c2;
    color:var(--palette-brown)
}
th,td {
    border-color:#cdb69d
}
.total-row td {
    background:var(--palette-butter);
    color:var(--palette-brown)
}
.table-link,.text-link,.back-link {
    color:var(--palette-terracotta)
}
.detail-art {
    background:#f7e8c2
}
.recipe-description,.detail-hero {
    border-color:#b99f83;
    background:#fffdf9
}
.step-number,.instruction>span {
    background:#edf1e8;
    color:var(--palette-olive)
}
.ingredient-dot {
    color:var(--palette-olive)
}
.alert,.detail-notice:not(:empty) {
    background:#edf1e8;
    border-color:var(--palette-olive);
    color:#4e6938
}
.delete-confirm {
    background:#fff4d7;
    border-color:#b99f83;
    color:var(--palette-brown)
}
.footer {
    color:#806c5c
}
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="dashboard.php">
            <span class="logo-box">
                <img src="assets/logo.webp" alt="Logo Buku Resep Keluarga">
            </span>
            <span>
                Buku Resep <b>Keluarga</b>
                <small>Resep rumahan, tersimpan rapi</small>
            </span>
        </a>

        <form class="global-search" action="resep.php" method="get">
            <input
                name="q"
                placeholder="Cari resep, kategori, bahan..."
                value="<?= e($_GET['q'] ?? '') ?>"
            >
            <button type="submit" aria-label="Cari resep">⌕</button>
        </form>

        <span class="profile">Ruang dapur keluarga</span>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <div class="side-label">MENU</div>
            <a class="nav-link <?= $halaman === 'beranda' ? 'active' : '' ?>" href="dashboard.php">
                Beranda
            </a>
            <a class="nav-link <?= in_array($halaman, ['resep', 'detail'], true) ? 'active' : '' ?>" href="resep.php">
                Resep
            </a>
            <a class="nav-link <?= $halaman === 'kategori' ? 'active' : '' ?>" href="dashboard.php?view=kategori">
                Kategori
            </a>
            <a class="nav-link <?= $halaman === 'rekap' ? 'active' : '' ?>" href="rekap.php">
                Rekap
            </a>
            <div class="side-note">
                ✦
                <p>Bagikan kehangatan lewat masakan favorit keluarga.</p>
            </div>
        </aside>

        <main class="content">
            <?php if (isset($_SESSION['pesan']) && $halaman !== 'detail') { ?>
                <div class="alert">
                    <?= e($_SESSION['pesan']) ?>
                </div>
                <?php unset($_SESSION['pesan']); ?>
            <?php } ?>
