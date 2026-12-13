<?php
  session_start();
  if(!isset($_SESSION['name'])) {
    echo("<h2>Вы не вошли в аккаунт! <br /> Через 3 секунды вы будете перенаправлены на страницу логина</h2> <br />");
    echo("<a href='login.html'>Войти в аккаунт</a>");
    echo("<meta http-equiv='refresh' content='3; url=login.html'></meta>");
    die();
  }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Счет за услуги</title>
    <style>

:root { color-scheme: light; --ink:#253254; --accent:#7157d9; --line:#e1e5f3; }
* { box-sizing:border-box; }
body { margin:0 auto; max-width:1180px; padding:44px 24px 60px; font-family:system-ui,-apple-system,"Segoe UI",sans-serif; color:var(--ink); background:radial-gradient(ellipse at top left,#eee8ff,transparent 55%),linear-gradient(135deg,#f5f7ff,#edf6fb); min-height:100vh; }
h1 { margin:0 0 28px; font-size:clamp(25px,4vw,42px); line-height:1.2; background:linear-gradient(110deg,#344b88,#8656cc,#147d97,#344b88); background-size:250% 100%; color:transparent; background-clip:text; -webkit-background-clip:text; animation:gradientFlow 9s ease-in-out infinite,headingBreathe 5s ease-in-out infinite; }
h3 { margin:0 0 18px; }
.filters { padding:24px; border:1px solid #fff; border-radius:20px; background:#ffffffd9; box-shadow:0 12px 35px #3548780c; }
.filters label { display:inline-block; margin:8px 6px 8px 0; font-size:14px; }
input,select { font:inherit; color:var(--ink); padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:#fff; transition:border-color .25s,box-shadow .25s,transform .25s,background-color .25s; }
input:hover,select:hover { border-color:#aa97df; transform:translateY(-1px); }
input:focus,select:focus { border-color:var(--accent); box-shadow:0 0 0 4px #7157d91b; outline:none; }
button { position:relative; overflow:hidden; font:inherit; font-weight:600; padding:11px 18px; margin:7px 5px 0 0; border:1px solid #d9d2f3; border-radius:11px; color:#53369d; background:#eee8fc; cursor:pointer; transition:transform .22s,box-shadow .22s,background-color .22s,color .22s,opacity .22s; }
button::after { content:""; position:absolute; inset:0; background:radial-gradient(circle,#ffffffa0,transparent 65%); opacity:0; transform:scale(.2); transition:transform .4s,opacity .4s; pointer-events:none; }
button:hover:not(:disabled) { transform:translateY(-3px); background:#e2d7fc; box-shadow:0 8px 18px #7157d929; }
button:active:not(:disabled) { transform:translateY(1px) scale(.95); box-shadow:0 2px 5px #7157d925; }
button:active::after { opacity:1; transform:scale(1.8); }
button:disabled { opacity:.45; cursor:not-allowed; }
button:focus-visible,th:focus-visible { outline:3px solid #7157d9; outline-offset:4px; }
#filters-toggle { margin-bottom:14px; }
.reveal-panel { display:grid; grid-template-rows:1fr; opacity:1; transform:translateY(0); transition:grid-template-rows .45s ease,opacity .35s ease,transform .45s ease,visibility .45s; visibility:visible; }
.reveal-panel.is-collapsed { grid-template-rows:0fr; opacity:0; transform:translateY(-10px); visibility:hidden; pointer-events:none; }
.reveal-inner { min-height:0; overflow:hidden; padding:4px; }
#filters-panel { animation:panelIn .65s ease both; }
#results-panel { animation:panelIn .75s .12s ease both; margin-top:20px; }
.table-scroll { overflow-x:auto; border:1px solid var(--line); border-radius:16px; background:white; box-shadow:0 14px 35px #2532540b; }
table { width:100%; border-collapse:separate; border-spacing:0; text-align:center; }
th,td { padding:15px 18px; border:0; border-bottom:1px solid #edf0f7; white-space:nowrap; }
th { position:relative; background:#f0edfb; color:#4e4281; cursor:pointer; transition:background-color .3s,color .3s,box-shadow .3s; }
th:hover { background:#e5ddfa; }
th.asc,th.desc { background:#e3dcfa; color:#593ba7; }
th.asc::after,th.desc::after { display:inline-block; margin-left:8px; animation:arrowIn .4s ease both; }
th.asc::after { content:'↑'; } th.desc::after { content:'↓'; }
th.sort-flash { animation:sortFlash .65s ease; }
td { background:transparent; transition:background-color .25s,box-shadow .25s; }
tbody tr { animation:rowIn .45s ease backwards; animation-delay:var(--row-delay,0ms); transition:transform .25s,box-shadow .25s,background-color .25s; }
tbody tr:hover { transform:translateY(-2px); background:#f3efff; box-shadow:0 5px 12px #7157d918; }
tbody tr:hover td { background:#f3efff; }
tbody[aria-busy="true"] { animation:tbodyShimmer 1.5s ease-in-out infinite; }
#loading { display:flex; align-items:center; gap:10px; min-height:28px; margin:14px 0; color:#67518f; animation:loadingPulse 1.4s ease-in-out infinite; }
#loading[hidden] { display:none; }
.spiner { display:inline-block; width:18px; height:18px; border:3px solid #dfd5f5; border-top-color:var(--accent); border-radius:50%; animation:spin .8s linear infinite; }
.pagination { display:flex; flex-wrap:wrap; align-items:center; gap:12px; margin-top:20px; }
#page-info { display:inline-flex; flex-wrap:wrap; align-items:center; gap:5px; line-height:1.6; }
#page-info::after { content:""; display:inline-block; width:16px; height:16px; margin-left:7px; border:2px solid #ded5f4; border-top-color:var(--accent); border-radius:50%; opacity:0; visibility:hidden; transition:opacity .25s,visibility .25s; }
#page-info.is-loading::after { opacity:1; visibility:visible; animation:spin .8s linear infinite; }
@keyframes rowIn { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }
@keyframes spin { to { transform:rotate(360deg); } }
@keyframes loadingPulse { 0%,100% { opacity:1; } 50% { opacity:.55; } }
@keyframes tbodyShimmer { 0%,100% { opacity:1; } 50% { opacity:.55; } }
@keyframes gradientFlow { 0%,100% { background-position:0% 50%; } 50% { background-position:100% 50%; } }
@keyframes headingBreathe { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-3px); } }
@keyframes arrowIn { from { opacity:0; transform:translateY(7px) scale(.5); } to { opacity:1; transform:translateY(0) scale(1); } }
@keyframes sortFlash { 0%,100% { box-shadow:inset 0 0 0 0 #9972ed00; } 40% { background:#d2bef8; box-shadow:inset 0 0 20px #9972ed55; } }
@keyframes panelIn { from { opacity:0; transform:translateY(15px); } to { opacity:1; transform:translateY(0); } }
@media(max-width:600px) { body { padding:26px 12px; } .filters { padding:16px; } input { max-width:100%; } th,td { padding:12px; } }
@media(prefers-reduced-motion:reduce) {
 *,*::before,*::after { animation:none !important; transition:none !important; scroll-behavior:auto !important; }
 tbody tr { opacity:1; transform:none; }
 button:hover:not(:disabled),button:active:not(:disabled),input:hover,select:hover,tbody tr:hover { transform:none; }
}
    </style>
    <script>
        let sort = 'operation_date';
        let dir = 'DESC';
        let page = 1;
        let isLastPage = true;
        let totalPages = 1;
        let total = 0;
        let sum = 0;
        let isLoading = false;
        let limit = 5;

        function showPages() {
            document.getElementById('page-info').innerHTML = `Страница ${page} из ${totalPages}. Всего записей: ${total}.<b> К оплате: ${sum} руб.</b>`;
            document.getElementById('prev').disabled = isLoading || page === 1;  //блочим кнопку на транице меньше одного 
            document.getElementById('next').disabled = isLoading || isLastPage;  //блочим кнопку на последней стр 
        }

        function prevPage() {
            if (!isLoading && page > 1) loadData(page - 1);
        }

        function nextPage() {
            if (!isLoading && !isLastPage) loadData(page + 1);
        }

        function showSort() {
            document.querySelectorAll('th').forEach((th) => {
                th.classList.remove('asc', 'desc');
                th.setAttribute('aria-sort', 'none');
            });
            document.getElementById('header_' + sort)
                .classList.add(dir === 'ASC' ? 'asc' : 'desc');
            const header = document.getElementById('header_' + sort);
            header.setAttribute('aria-sort', dir === 'ASC' ? 'ascending' : 'descending');
            header.classList.remove('sort-flash');
            void header.offsetWidth;
            header.classList.add('sort-flash');
        }

        async function sortBy(column) {
            if (isLoading) return;
            const oldSort = sort;
            const oldDir = dir;
            dir = sort === column && dir === 'ASC' ? 'DESC' : 'ASC';
            sort = column;
            if (!await loadData(1)) {
                sort = oldSort;
                dir = oldDir;
            }
            showSort();
        }

        async function requestPage(params, number) {
            const query = new URLSearchParams(params);
            query.set('page', number);
            const response = await fetch('api/invoice_service.php?' + query.toString());
            if (response.status === 401) {
                window.location.href = 'login.html';
                throw new Error('Необходима авторизация');
            }
            if (!response.ok) {
                throw new Error(`Ошибка ${response.status}: ${await response.text()}`);
            }
            const data = await response.json();
            if (!data || !Array.isArray(data.calcs) ||
                !Number.isInteger(Number(data.totalPages)) || Number(data.totalPages) < 1 ||
                !Number.isInteger(Number(data.total)) || Number(data.total) < 0) {
                throw new Error('Некорректный ответ сервера: ожидаются calcs, total и totalPages');
            }
            return data;
        }

        async function loadData(targetPage = 1) {
            if (isLoading) return false;
            isLoading = true;
            document.getElementById('loading').hidden = false;
            document.getElementById('page-info').classList.add('is-loading');
            showPages();
            document.getElementById('calcs').setAttribute('aria-busy', 'true');

            const params = new URLSearchParams({
                date_from: document.getElementById('date_from').value,
                date_to: document.getElementById('date_to').value,
                z_max: document.getElementById('z_max').value,
                z_min: document.getElementById('z_min').value,
                sort: sort,
                dir: dir,
                limit: limit,

            });

            try {
                let data = await requestPage(params, targetPage);
                // После удаления записей запрашиваем последнюю существующую страницу.
                if (targetPage > Number(data.totalPages)) {
                    targetPage = Number(data.totalPages);
                    data = await requestPage(params, targetPage);
                }

                page = targetPage;
                totalPages = Number(data.totalPages);
                total = Number(data.total);
                sum = Number(data.sum);
                isLastPage = page >= totalPages;
                showCalcs(data.calcs);
            //    document.getElementById('total').textContent = `Всего операций(Вывод операций как у Ксении): ${data.total}`; //как у Ксении, чтобы выводилось
                return true;
            } catch (error) {
                console.error(error);
                alert(error.message);
                return false;
            } finally {
                isLoading = false;
                document.getElementById('loading').hidden = true;
                document.getElementById('page-info').classList.remove('is-loading');
                document.getElementById('calcs').setAttribute('aria-busy', 'false');
                showPages();
            }
        }

        function showCalcs(calcs) {
            const tbody = document.getElementById('calcs');
            tbody.replaceChildren();
            if (calcs.length === 0) {
                const cell = tbody.insertRow().insertCell();
                cell.colSpan = 5;
                cell.textContent = 'Ничего не найдено';
                return;
            }
            calcs.forEach((row, index) => {
                const tr = tbody.insertRow();
                tr.style.setProperty('--row-delay', `${index * 55}ms`);
                ['operation_date', 'x', 'y', 'operation', 'z'].forEach((key) => {
                    tr.insertCell().textContent = row[key] ?? '';
                });
            });
        }

        function resetFilter() {
            if (isLoading) return;
            ['date_from', 'date_to', 'z_max', 'z_min'].forEach((id) => {
                document.getElementById(id).value = '';
            });
            loadData(1);
        }

        async function changeLimit() {
    const select = document.getElementById('limit');

    if (isLoading) {
        select.value = String(limit);
        return;
    }

    const oldLimit = limit;
    limit = Number(select.value);

    if (!await loadData(1)) {
        limit = oldLimit;
        select.value = String(oldLimit);
        }
    }

        function toggleFilters() {
            const button = document.getElementById('filters-toggle');
            const expanded = button.getAttribute('aria-expanded') !== 'true';
            button.setAttribute('aria-expanded', String(expanded));
            button.textContent = expanded ? 'Скрыть фильтры' : 'Показать фильтры';
            ['filters-panel', 'results-panel'].forEach((id) => {
                const panel = document.getElementById(id);
                panel.classList.toggle('is-collapsed', !expanded);
                panel.inert = !expanded;
            });
        }

        window.onload = () => {
            document.querySelectorAll('th[onclick]').forEach((header) => {
                header.tabIndex = 0;
                header.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        header.click();
                    }
                });
            });
            showSort();
            loadData(1);
        };
    </script>
</head>
<body>
    <h1>За прошедший период вы совершили следующие операции</h1>

    <button id="filters-toggle" type="button" aria-controls="filters-panel results-panel" aria-expanded="true" onclick="toggleFilters()">Скрыть фильтры</button>
    <div id="filters-panel" class="reveal-panel"><div class="reveal-inner">
    <div class="filters">
        <h3>Фильтры</h3>
        <label for="date_from">С: </label>
        <input type="date" id="date_from"/>
        <label for="date_to">По: </label>
        <input type="date" id="date_to" />
        <br>
        <label for="z_max">Результат не больше:</label>
        
        <input type="number" id="z_max" step="any" />
        <br>
        <label for="z_min">Результат не меньше:</label>
        <input type="number" id="z_min" step="any" />
        <br>
        <button onclick="loadData(1)">Применить</button>
        <button onclick="resetFilter()">Сбросить</button>
        <br>
    </div>
    
    </div></div>
    <div id="loading" role="status" aria-live="polite" hidden>
        <span class="spiner" aria-hidden="true"></span>
        <span>Загрузка данных...</span>
    </div>
    <div id="results-panel" class="reveal-panel"><div class="reveal-inner">
    <div class="table-scroll">
    <table>
        <thead>
            <tr>
                <th id="header_operation_date" onclick="sortBy('operation_date')">Время</th>
                <th id="header_x" onclick="sortBy('x')">x</th>
                <th id="header_y" onclick="sortBy('y')">y</th>
                <th id="header_operation" onclick="sortBy('operation')">Операция</th>
                <th id="header_z" onclick="sortBy('z')">Результат</th>
            </tr>
        </thead>
        <tbody id="calcs">
            <tr>
                <td colspan="5">Загрузка...</td>
            </tr>
        </tbody>
    </table>
    </div>
    </div></div>

    <div class="pagination">
    <button id="prev" disabled onclick="prevPage()">НАЗАД</button>
    <span id="page-info"></span>
    <button id="next" disabled onclick="nextPage()">ВПЕРЕД</button>
    <select id="limit" onchange="changeLimit()">
        <option value="5">5</option>
        <option value="10">10</option>
        <option value="20">20</option>
    </select>
    </div>
 <!--   <p id = "total"></p>      //артефакт от способа вывода кол-ва операций Ксении  -->
</body>
</html>