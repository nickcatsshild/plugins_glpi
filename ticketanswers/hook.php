<?php
/**
 * Hook file for Ticket Answers plugin
 */

function plugin_ticketanswers_install() {
    global $DB;
    
    if (!$DB->tableExists('glpi_plugin_ticketanswers_views')) {
        $query = "CREATE TABLE `glpi_plugin_ticketanswers_views` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `ticket_id` INT(11) UNSIGNED DEFAULT NULL,
            `users_id` INT(11) UNSIGNED NOT NULL,
            `followup_id` VARCHAR(255) NOT NULL,
            `viewed_at` DATETIME NOT NULL,
            `message_id` VARCHAR(255) DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `unique_view` (`users_id`, `ticket_id`, `followup_id`),
            KEY `ticket_id` (`ticket_id`),
            KEY `users_id` (`users_id`),
            KEY `followup_id` (`followup_id`(191))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if (!$DB->query($query)) {
            Plugin::log("Error creating glpi_plugin_ticketanswers_views table: " . $DB->error(), true);
            return false;
        }
    }
    
    return true;
}
function plugin_ticketanswers_update($old_version) {
   global $DB;
    
   if (version_compare($old_version, '1.1.1', '<')) {
       if ($DB->fieldExists('glpi_plugin_ticketanswers_views', 'message_id') && !$DB->fieldExists('glpi_plugin_ticketanswers_views', 'followup_id')) {
           $DB->query("ALTER TABLE `glpi_plugin_ticketanswers_views` CHANGE `message_id` `followup_id` VARCHAR(255) NOT NULL, ADD COLUMN `message_id` VARCHAR(255) DEFAULT NULL;");
           Plugin::log("TicketAnswers: Schema updated for version 1.1.1.", true);
       }
   }
    
   return true;
}

function plugin_ticketanswers_uninstall() {
   global $DB;
    
   if ($DB->tableExists("glpi_plugin_ticketanswers_views")) {
       if (!$DB->query("DROP TABLE `glpi_plugin_ticketanswers_views`")) {
           Plugin::log("Error dropping glpi_plugin_ticketanswers_views table: " . $DB->error(), true);
           return false;
       }
   }
    
   return true;
}
