<?php
require_once __DIR__ . '/../models/Chambre.php';
require_once __DIR__ . '/../utils/Validator.php';
require_once __DIR__ . '/../utils/Security.php';
require_once __DIR__ . '/../utils/Response.php';

class ChambreController {
    private $model;

    public function __construct() {
        $this->model = new Chambre();
    }

    public function index($query) {
        $filters = [
            'statut' => $query['statut'] ?? null,
            'capacite_min' => isset($query['capacite_min']) ? (int)$query['capacite_min'] : null,
            'prix_max' => isset($query['prix_max']) ? (float)$query['prix_max'] : null,
            'lit_type' => $query['lit_type'] ?? null,
            'vue_type' => $query['vue_type'] ?? null,
        ];
        $limit = isset($query['limit']) ? (int)$query['limit'] : null;
        $offset = isset($query['offset']) ? (int)$query['offset'] : 0;
        $items = $this->model->findAll(array_filter($filters, fn($v) => $v !== null), $limit, $offset);
        return Response::success($items);
    }

    public function show($id) {
        $item = $this->model->findById((int)$id);
        if (!$item) { return Response::notFound(); }
        return Response::success($item);
    }

    public function available($query) {
        $dateDebut = $query['date_debut'] ?? null;
        $dateFin = $query['date_fin'] ?? null;
        if (!$dateDebut || !$dateFin) { return Response::validationError(['date' => ['date_debut et date_fin requis']]); }
        $filters = [
            'capacite_min' => isset($query['capacite_min']) ? (int)$query['capacite_min'] : null,
            'prix_max' => isset($query['prix_max']) ? (float)$query['prix_max'] : null,
        ];
        $items = $this->model->findAvailable($dateDebut, $dateFin, array_filter($filters, fn($v) => $v !== null));
        return Response::success($items);
    }

    public function store($payload) {
        Security::requireAdmin();
        $validator = new Validator();
        if (!$validator->validateChambre($payload) || $validator->fails()) {
            return Response::validationError($validator->errors());
        }
        $payload['equipements'] = isset($payload['equipements']) ? json_encode($payload['equipements']) : null;
        $ok = $this->model->create($payload);
        if (!$ok) { return Response::serverError(); }
        return Response::created($payload);
    }

    public function update($id, $payload) {
        Security::requireAdmin();
        $ok = $this->model->update((int)$id, $payload);
        if (!$ok) { return Response::serverError(); }
        return Response::updated(['id' => (int)$id]);
    }

    public function destroy($id) {
        Security::requireAdmin();
        $ok = $this->model->delete((int)$id);
        if (!$ok) { return Response::serverError(); }
        return Response::deleted();
    }
}
