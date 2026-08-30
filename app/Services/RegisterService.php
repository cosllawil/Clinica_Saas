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

    /**
     * @param array $data All data collected from the registration wizard
     * @return bool True if successful, throws Exception otherwise
     */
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

            // 1. Create Clinic
            $clinicaId = $this->clinicRepo->create($data);

            // 2. Create Default Branch (Sede)
            $sedeId = $this->branchRepo->create($data, $clinicaId);

            // 3. Create User
            $usuarioId = $this->userRepo->createTenantUser($data, $clinicaId, $sedeId);

            // 4. Assign User as Owner of the Clinic
            $this->userRepo->assignOwnerToClinic($usuarioId, $clinicaId);

            $this->db->commit();

            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
