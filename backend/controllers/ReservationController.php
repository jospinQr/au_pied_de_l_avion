<?php
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../utils/Validator.php';
require_once __DIR__ . '/../utils/Security.php';
require_once __DIR__ . '/../utils/Response.php';

class ReservationController {
    private $model;

    public function __construct() {
        $this->model = new Reservation();
    }

    public function index($query) {
        $filters = [
            'type' => $query['type'] ?? null,
            'statut' => $query['statut'] ?? null,
            'date_debut' => $query['date_debut'] ?? null,
            'date_fin' => $query['date_fin'] ?? null,
            'search' => $query['search'] ?? null,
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

    public function store($payload) {
        $validator = new Validator();
        if (!$validator->validateReservation($payload) || $validator->fails()) {
            return Response::validationError($validator->errors());
        }

        if ($payload['type'] === 'chambre') { $payload['salle_id'] = null; }
        if ($payload['type'] === 'salle') { $payload['chambre_id'] = null; }

        $result = $this->model->createSafe($payload);
        if (isset($result['error'])) {
            return Response::conflict($result['error']);
        }
        return Response::created($result);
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

    public function confirm($token) {
        $ok = $this->model->confirmByToken($token);
        if (!$ok) { return Response::serverError(); }
        return Response::success(null, 'Réservation confirmée');
    }

    public function stats() {
        Security::requireAdmin();
        return Response::success($this->model->getStats());
    }
}
