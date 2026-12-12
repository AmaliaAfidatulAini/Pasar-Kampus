<?php

declare(strict_types=1);

Session::role_include('admin');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    redirect('/admin/tawaran', 303);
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

    $where = '';
    $bindings = [];
    if ($search !== '') {
        $where = ' WHERE (o.product_title ILIKE :search_product
            OR o.buyer_name ILIKE :search_buyer
            OR o.seller_name ILIKE :search_seller)';
        $term = '%' . $search . '%';
        $bindings = [':search_product' => $term, ':search_buyer' => $term, ':search_seller' => $term];
    }

    $total = (int) DB::fetch(DB::query('SELECT COUNT(*) AS total FROM v_admin_offers'))['total'];
    $filtered = (int) DB::fetch(DB::query('SELECT COUNT(*) AS total FROM v_admin_offers o' . $where, $bindings))['total'];
    $orderColumns = [0 => 'o.id', 1 => 'o.product_title', 2 => 'o.buyer_name', 3 => 'o.seller_name', 4 => 'o.offer_price', 5 => 'o.state', 6 => 'o.created_at'];
    $orderIndex = (int) ($_GET['order'][0]['column'] ?? 0);
    $order = $orderColumns[$orderIndex] ?? 'o.id';
    $direction = strtolower((string) ($_GET['order'][0]['dir'] ?? 'asc')) === 'desc' ? 'DESC' : 'ASC';
    $rows = DB::query(
        "SELECT o.id, o.product_title, o.asking_price, o.offer_price, o.buyer_name, o.seller_name, o.state, o.created_at
         FROM v_admin_offers o{$where}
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
        if ($query === 'table') {
            response_json(table(), 200);
        } else {
            throw new InvalidArgumentException('Query tawaran tidak valid.');
        }
    } catch (InvalidArgumentException $error) {
        response_json(['error' => $error->getMessage()], 400);
    } catch (Throwable $error) {
        error_log($error->getMessage());
        response_json(['error' => 'Terjadi kesalahan server.'], 500);
    }
}

handle();
