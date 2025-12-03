/**
 * Variável de mapeamento para tradução de status e prioridades.
 */
const STATUS_MAP = {
    'OPEN': { class: 'open', text: 'ABERTO' },
    'IN PROGRESS': { class: 'in-progress', text: 'EM PROGRESSO' },
    'CLOSED': { class: 'closed', text: 'CONCLUÍDO' }
};

const PRIORITY_MAP = {
    'High': { class: 'high', text: 'ALTA' },
    'Medium/High': { class: 'pending', text: 'MÉDIA' },
    'Low': { class: 'low', text: 'BAIXA' }
};

$(document).ready(function () {

    // --- LÓGICA DE PRIORIDADE (new-ticket.html) ---
    $('.priority-btn').on('click', function () {
        $('.priority-btn').removeClass('active');
        $(this).addClass('active');
        const priorityValue = $(this).data('priority-val');
        $('#selected-priority-input').val(priorityValue);
    });

    if ($('#ticket-submission-form').length) {
        $('.priority-btn[data-priority-val="Medium/High"]').click();
    }

    // --- LÓGICA DE LISTAGEM (view-tickets.html) ---
    if ($('.dashboard-container').length) {

        // 1. Exibe Alerta de Sucesso
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('status') === 'success' && urlParams.get('id')) {
            const ticketId = urlParams.get('id');
            const $alert = $('#success-alert');
            $alert.text(`Chamado ${ticketId} criado com sucesso!`).show();
            setTimeout(() => $alert.fadeOut(), 5000);
        }

        // 2. Carrega a lista de tickets
        loadTicketsList();

        // 3. Configura a busca
        $('.search-btn').on('click', function () {
            const searchTerm = $('#search-input').val();
            loadTicketsList(searchTerm);
        });

        // 4. Configura os filtros
        $('.filter-by-group').on('click', '.filter-btn', function () {
            const filterParam = $(this).data('filter');
            loadTicketsList(null, filterParam);
        });

        // 5. Configura o botão de exclusão de dados antigos
        setupDeleteOldDataListener();
    }
});

/**
 * Faz a chamada AJAX para o PHP para carregar e renderizar a lista de tickets.
 */
function loadTicketsList(search = null, filter = null) {
    const $tbody = $('.tickets-table-container table tbody');
    $tbody.html('<tr><td colspan="6" style="text-align: center; color: var(--text-medium);">Buscando dados no servidor...</td></tr>');

    $.ajax({
        url: '../load_tickets.php',
        method: 'GET',
        data: { search: search, filter: filter },
        dataType: 'json',
        success: function (response) {
            $tbody.empty();

            if (response.length === 0) {
                $tbody.append('<tr><td colspan="6" style="text-align: center; color: var(--text-medium);">Nenhum chamado encontrado.</td></tr>');
                return;
            }

            response.forEach(ticket => {
                const statusInfo = STATUS_MAP[ticket.status] || { class: 'closed', text: ticket.status };
                const priorityInfo = PRIORITY_MAP[ticket.prioridade] || { class: 'low', text: ticket.prioridade };

                let actionsHtml = '';
                if (ticket.status !== 'CLOSED') {
                    actionsHtml += `<button class="action-btn complete-btn" data-id="${ticket.id_chamado}">Concluir</button>`;
                    actionsHtml += `<button class="action-btn cancel-btn" data-id="${ticket.id_chamado}">Cancelar</button>`;
                } else {
                    actionsHtml = `<span style="color: var(--status-closed); font-weight: 700;">${statusInfo.text}</span>`;
                }

                const row = `
                    <tr class="ticket-row" data-id="${ticket.id_chamado}">
                        <td>${ticket.id}</td>
                        <td>${ticket.titulo || 'N/A'}</td> 
                        <td><span class="status-indicator ${statusInfo.class}"></span> ${statusInfo.text}</td>
                        <td><span class="priority-indicator ${priorityInfo.class}"></span> ${priorityInfo.text}</td>
                        <td>${ticket.openDate}</td>
                        <td>${actionsHtml}</td>
                    </tr>
                `;
                $tbody.append(row);
            });

            setupActionListeners();
            setupRowListeners();
        },
        error: function () {
            $tbody.html('<tr><td colspan="6" style="text-align: center; color: #ff5252;">Erro ao carregar dados. Verifique o arquivo load_tickets.php.</td></tr>');
        }
    });
}

/**
 * Funções de Ação
 */
function setupActionListeners() {
    $('.complete-btn').on('click', function () {
        const ticketId = $(this).data('id');
        if (confirm(`Tem certeza que deseja CONCLUIR o chamado NEX-${ticketId}?`)) {
            updateTicketStatus(ticketId, 'CLOSED');
        }
    });

    $('.cancel-btn').on('click', function () {
        const ticketId = $(this).data('id');
        if (confirm(`Tem certeza que deseja CANCELAR o chamado NEX-${ticketId}? (Será marcado como CONCLUÍDO)`)) {
            updateTicketStatus(ticketId, 'CLOSED');
        }
    });
}

function updateTicketStatus(id, newStatus) {
    $.ajax({
        url: '../update_status.php',
        method: 'POST',
        data: { id: id, status: newStatus },
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                alert(`Chamado NEX-${id} atualizado para ${newStatus}.`);
                loadTicketsList();
            } else {
                alert('Erro ao atualizar o chamado: ' + response.message);
            }
        },
        error: function () {
            alert('Erro de comunicação com o servidor ao tentar atualizar o status.');
        }
    });
}

/**
 * Lógica de Exclusão de Dados Antigos
 */
function setupDeleteOldDataListener() {
    $('#delete-old-data-btn').on('click', function () {
        if (confirm("ATENÇÃO: Você tem certeza que deseja excluir permanentemente TODOS os chamados CONCLUÍDOS do banco de dados? Esta ação não pode ser desfeita.")) {

            $.ajax({
                url: '../delete_old_data.php',
                method: 'POST',
                dataType: 'json',
                success: function (response) {
                    alert(response.message);
                    if (response.success) {
                        loadTicketsList();
                    }
                },
                error: function () {
                    alert('Erro de comunicação com o servidor ao tentar excluir dados.');
                }
            });
        }
    });
}

/**
 * Lógica de Visualização de Detalhes
 */
function setupRowListeners() {
    $('.tickets-table-container table tbody .ticket-row').on('click', function (e) {
        if ($(e.target).hasClass('action-btn') || $(e.target).is('button')) {
            return;
        }

        const ticketId = $(this).data('id');
        showTicketDetails(ticketId);
    });
}

function showTicketDetails(id) {
    $.ajax({
        url: '../get_ticket_details.php',
        method: 'GET',
        data: { id: id },
        dataType: 'json',
        success: function (ticket) {
            if (ticket.success && ticket.data) {
                const data = ticket.data;

                const statusText = STATUS_MAP[data.status] ? STATUS_MAP[data.status].text : 'Desconhecido';
                const priorityText = PRIORITY_MAP[data.prioridade] ? PRIORITY_MAP[data.prioridade].text : 'Desconhecido';

                const detailsHtml = `
TITULO: ${data.titulo}
ID: NEX-${data.id_chamado} | ABERTO EM: ${data.data_abertura}
--------------------------------------------------
STATUS: ${statusText}
PRIORIDADE: ${priorityText}
EQUIPAMENTO AFETADO: ${data.equipamento_afetado}

DETALHES COMPLETOS:
${data.descricao_detalhada}
                `;

                alert(detailsHtml);

            } else {
                alert('Erro ao carregar detalhes: ' + ticket.message);
            }
        },
        error: function () {
            alert('Erro de comunicação ao buscar detalhes.');
        }
    });
}