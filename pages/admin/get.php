<?php

declare(strict_types=1);

Session::role_include('admin');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    redirect('/admin', 303);
}

function overview(): array
{
    $stats = DB::query('SELECT * FROM v_admin_stats', [], 'fetch');
    $stats = array_map('intval', is_array($stats) ? $stats : []);

    $campus = array_map(static fn(array $row): array => [
        'campus' => (string) $row['campus'],
        'total' => (int) $row['total'],
    ], DB::query('SELECT campus, total FROM v_admin_campus_distribution', [], 'fetchAll'));

    $activity = DB::query(
        'SELECT type, label, detail, happened_at FROM v_admin_activity
         ORDER BY happened_at DESC NULLS LAST
         LIMIT 10',
        [],
        'fetchAll'
    );

    $categories = DB::query('SELECT id, name FROM v_categories ORDER BY name', [], 'fetchAll');

    return [
        'stats' => $stats,
        'campus' => $campus,
        'activity' => $activity,
        'categories' => $categories,
    ];
}

function trend(): array
{
    $period = $_GET['period'] ?? 'month';
    $period = is_string($period) && in_array($period, ['week', 'month', 'year'], true) ? $period : 'month';
    $category = (int) ($_GET['category'] ?? 0);

    $rows = DB::fetchAll(DB::query(
        'SELECT bucket, posted, invoiced FROM admin_activity_trend(?, ?)',
        [$period, $category]
    ));

    return array_map(static fn(array $row): array => [
        'bucket' => (string) $row['bucket'],
        'posted' => (int) $row['posted'],
        'invoiced' => (int) $row['invoiced'],
    ], $rows);
}

function handle(): void
{
    $query = $_GET['query'] ?? 'overview';

    try {
        if ($query === 'overview') {
            response_json(overview(), 200);
        } elseif ($query === 'trend') {
            response_json(['trend' => trend()], 200);
        } else {
            throw new InvalidArgumentException('Query dashboard tidak valid.');
        }
    } catch (InvalidArgumentException $error) {
        response_json(['error' => $error->getMessage()], 400);
    } catch (Throwable $error) {
        error_log($error->getMessage());
        response_json(['error' => 'Terjadi kesalahan server.'], 500);
    }
}

handle();
