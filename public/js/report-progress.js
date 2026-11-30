// Atualiza a barra de progresso consultando o status do relatório a cada segundo.
(function () {
    var box = document.getElementById('report-box');
    if (!box || box.dataset.finished === '1') {
        return;
    }

    var statusUrl = box.dataset.statusUrl;
    var bar = document.getElementById('report-bar');
    var statusEl = document.getElementById('report-status');
    var errorEl = document.getElementById('report-error');
    var linkBox = document.getElementById('report-link-box');
    var link = document.getElementById('report-link');

    function render(data) {
        bar.style.width = data.progress + '%';
        bar.textContent = data.progress + '%';
        statusEl.textContent = data.statusLabel;

        if (data.status === 'failed') {
            bar.classList.add('progress-bar-error');
            errorEl.textContent = data.error || 'Não foi possível gerar o relatório.';
            errorEl.hidden = false;
        }

        if (data.url) {
            link.href = data.url;
            linkBox.hidden = false;
        }
    }

    function poll() {
        fetch(statusUrl, { headers: { 'Accept': 'application/json' } })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.json();
            })
            .then(function (data) {
                render(data);
                if (!data.finished) {
                    setTimeout(poll, 1000);
                }
            })
            .catch(function () {
                statusEl.textContent = 'Erro ao consultar o status. Tentando novamente...';
                setTimeout(poll, 3000);
            });
    }

    poll();
})();
