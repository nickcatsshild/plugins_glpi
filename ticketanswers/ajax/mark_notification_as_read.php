<?php
include ("../../../inc/includes.php");

if (!Session::checkLoginUser()) {
    // Evita a execução se o usuário não estiver logado
    exit();
}

$ticket_id = filter_input(INPUT_GET, 'ticket_id', FILTER_VALIDATE_INT, ['options' => ['default' => 0]]);
$followup_id = filter_input(INPUT_GET, 'followup_id', FILTER_SANITIZE_SPECIAL_CHARS);
$notification_type = filter_input(INPUT_GET, 'type', FILTER_SANITIZE_SPECIAL_CHARS, ['options' => ['default' => 'followup']]);
$message_id = filter_input(INPUT_GET, 'message_id', FILTER_SANITIZE_SPECIAL_CHARS);
$users_id = Session::getLoginUserID();
$success = false;

error_log("Marcando notificação como lida: tipo=$notification_type, ticket=$ticket_id, followup=$followup_id, user=$users_id, message_id=$message_id");

if ($ticket_id > 0 && $users_id > 0) {
    global $DB;

    $actual_followup_id = '';

    if ($notification_type === 'group') {
        $actual_followup_id = $ticket_id + 10000000;
    } else if ($notification_type === 'observer' || $notification_type === 'group_observer') {
        $actual_followup_id = $ticket_id + 20000000;
    } else if ($notification_type === 'assigned') {
        $actual_followup_id = $ticket_id + 30000000;
    } else if ($notification_type === 'status_change') {
        $actual_followup_id = "status_{$ticket_id}_" . ($followup_id > 0 ? $followup_id : "any");
    } else if ($notification_type === 'pending_reason') {
        $actual_followup_id = $ticket_id + 50000000;
    } else { // 'followup', 'validation', 'technician_response', etc.
        $actual_followup_id = intval($followup_id);
    }

    error_log("DEBUG: Após cálculo - notification_type=$notification_type, ticket_id=$ticket_id, original_followup_id=$followup_id, actual_followup_id=$actual_followup_id");

    try {
        $current_datetime = date('Y-m-d H:i:s');
        $input = [
            'ticket_id'   => $ticket_id,
            'users_id'    => $users_id,
            'followup_id' => $actual_followup_id,
            'viewed_at'   => $current_datetime,
            'message_id'  => $message_id,
        ];

        // Usar INSERT IGNORE para evitar erros de chave duplicada e depois fazer o UPDATE
        // Isso é mais seguro que ON DUPLICATE KEY UPDATE em alguns cenários de replicação
        $DB->insert('glpi_plugin_ticketanswers_views', $input, ['IGNORE' => true]);

        // Se a inserção falhou (provavelmente por chave duplicada), fazemos o update
        if ($DB->affected_rows() == 0) {
            $DB->update('glpi_plugin_ticketanswers_views',
                ['viewed_at' => $current_datetime],
                [
                    'ticket_id'   => $ticket_id,
                    'users_id'    => $users_id,
                    'followup_id' => $actual_followup_id,
                ]
            );
        }

        error_log("Registro inserido ou atualizado com sucesso para followup_id=$actual_followup_id");
        $success = true;

    } catch (Exception $e) {
        error_log("Exceção ao inserir/atualizar registro: " . $e->getMessage());
        $success = false;
    }
}

if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success]);
    exit();
}

if ($ticket_id > 0) {
    Html::redirect($CFG_GLPI["root_doc"] . "/front/ticket.form.php?id=" . $ticket_id);
} else {
    Html::redirect($CFG_GLPI["root_doc"] . "/plugins/ticketanswers/front/index.php");
}
