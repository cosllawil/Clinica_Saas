<?php

declare(strict_types=1);

require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Repositories/ClinicRepository.php';
require_once __DIR__ . '/../Repositories/BranchRepository.php';
require_once __DIR__ . '/../Repositories/UserRepository.php';

final class RegisterService
{
    private PDO $db;
    private ClinicRepository $clinicRepo;
    private BranchRepository $branchRepo;
    private UserRepository $userRepo;

    public function __construct()
    {
        $this->db = Database::connection();
        $this->clinicRepo = new ClinicRepository();
        $this->branchRepo = new BranchRepository();
        $this->userRepo = new UserRepository($this->db);
    }

    
    public function registerTenant(array $data): bool
    {
        if (!empty($data['ruc']) && $this->clinicRepo->existsByRuc($data['ruc'])) {
            throw new Exception('Ya existe una clínica registrada con este RUC.');
        }

        if (!empty($data['nombre_comercial']) && $this->clinicRepo->existsByNombreComercial($data['nombre_comercial'])) {
            throw new Exception('Ya existe una clínica registrada con este Nombre Comercial.');
        }

        try {
            $this->db->beginTransaction();

            
            $clinicaId = $this->clinicRepo->create($data);

            
            $sedeId = $this->branchRepo->create($data, $clinicaId);

            
            $usuarioId = $this->userRepo->createTenantUser($data, $clinicaId, $sedeId);

            
            $this->userRepo->assignOwnerToClinic($usuarioId, $clinicaId);

            $this->db->commit();

            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
