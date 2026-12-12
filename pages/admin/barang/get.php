<?php

declare(strict_types=1);

Session::role_include('admin');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    redirect('/admin/barang', 303);
}

function detail(): ?array
{
    $id = (int) ($_GET['id'] ?? 0);
    $product = DB::fetch(DB::query(
        'SELECT d.id,
            d.title AS nama,
            d.seller_name AS penjual,
            d.description_display AS description,
            d.price,
            d.original_price,
            COALESCE(p.delivery_methods, \'\') AS delivery_method,
            d.lifecycle,
            d.lifecycle_label
         FROM v_product_display d
         JOIN products p ON p.product_id = d.id
         WHERE d.id = ?',
        [$id]
    ));
    if (!$product) {
        return null;
    }
    // The modal writes this with textContent, so drop the markup Quill left in
    // the stored description and decode the entities around it.
    $product['description'] = html_entity_decode(strip_tags((string) $product['description']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return $product;
}

function table(): array
{
    $draw = max(0, (int) ($_GET['draw'] ?? 0));
    $start = max(0, (int) ($_GET['start'] ?? 0));
    $length = (int) ($_GET['length'] ?? 10);
    $length = $length < 1 ? 10 : min($length, 100);
    $searchInput = $_GET['search'] ?? [];
    $search = is_array($searchInput) && is_string($searchInput['value'] ?? null)
        ? trim($searchInput['value'])
        : '';

    $from = ' FROM v_product_display d';
    $whereSql = '';
    $bindings = [];
    if ($search !== '') {
        $whereSql = " WHERE (d.title ILIKE :search_name
            OR d.seller_name ILIKE :search_seller
            OR d.category ILIKE :search_category)";
        $term = '%' . $search . '%';
        $bindings = [':search_name' => $term, ':search_seller' => $term, ':search_category' => $term];
    }

    $total = (int) DB::fetch(DB::query('SELECT COUNT(*) AS total FROM v_product_display'))['total'];
    $filtered = (int) DB::fetch(DB::query('SELECT COUNT(*) AS total' . $from . $whereSql, $bindings))['total'];
    $orderColumns = [0 => 'd.id', 1 => 'd.title', 2 => 'd.seller_name', 3 => 'd.category', 4 => 'd.lifecycle_label'];
    $orderIndex = (int) ($_GET['order'][0]['column'] ?? 0);
    $order = $orderColumns[$orderIndex] ?? 'd.id';
    $direction = strtolower((string) ($_GET['order'][0]['dir'] ?? 'asc')) === 'desc' ? 'DESC' : 'ASC';
    $rows = DB::query(
        "SELECT d.id,
            d.title AS nama,
            d.seller_name AS penjual,
            d.category AS kategori,
            d.lifecycle,
            d.lifecycle_label
         {$from}{$whereSql}
         ORDER BY {$order} {$direction} LIMIT :limit OFFSET :offset",
        [...$bindings, ':limit' => $length, ':offset' => $start],
        'fetchAll'
    );
    return [
        'draw' => $draw,
        'recordsTotal' => $total,
        'recordsFiltered' => $filtered,
        'data' => $rows,
    ];
}

function handle(): void
{
    $query = $_GET['query'] ?? 'table';

    try {
        if ($query === 'detail') {
            $data = detail();
            if ($data === null) {
                response_json(['error' => 'Barang tidak ditemukan.'], 404);
            }
            response_json($data, 200);
        } elseif ($query === 'table') {
            response_json(table(), 200);
        } else {
            throw new InvalidArgumentException('Query barang tidak valid.');
        }
    } catch (InvalidArgumentException $error) {
        response_json(['error' => $error->getMessage()], 400);
    } catch (Throwable $error) {
        error_log($error->getMessage());
        response_json(['error' => 'Terjadi kesalahan server.'], 500);
    }
}

handle();
