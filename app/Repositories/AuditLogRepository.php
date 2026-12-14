<?php

declare(strict_types=1);

final class AuditLogRepository
{
    public function __construct(private readonly PDO $db) {}

    public function register(array $audit): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO audit_logs (
                clinica_id, sede_id, user_id, action, module, entity, entity_id,
                old_values, new_values, ip, user_agent, request_id
            ) VALUES (
                :clinica_id, :sede_id, :user_id, :action, :module, :entity, :entity_id,
                :old_values, :new_values, :ip, :user_agent, :request_id
            )'
        );
        $statement->execute($audit);
    }
}
