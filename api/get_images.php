<?php
header('Content-Type: application/json');
require_once '../includes/db.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
$offset = ($page - 1) * $limit;
    $search = isset($_GET['q']) ? $_GET['q'] : '';
    $filter = isset($_GET['filter']) ? $_GET['filter'] : 'ALL';
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

    try {
        $sql = "SELECT i.id, i.type, i.url, i.thumbnail, i.title, i.author, i.aspect_ratio, i.created_at, i.note, i.rating, i.filters, GROUP_CONCAT(t.name) as tags_string 
                FROM images i 
                LEFT JOIN image_tags it ON i.id = it.image_id 
                LEFT JOIN tags t ON it.tag_id = t.id";
        
        $whereClauses = [];
        $params = [];

        if ($id) {
            $whereClauses[] = "i.id = :id";
            $params[':id'] = $id;
        } else {
            // Standard Filters
            if (!empty($search)) {
                $whereClauses[] = "(i.title LIKE :search OR i.author LIKE :search OR t.name LIKE :search)";
                $params[':search'] = "%$search%";
            }

            if ($filter !== 'ALL') {
                if ($filter === 'STARRED') {
                    $whereClauses[] = "i.rating > 0";
                } else {
                    $whereClauses[] = "(i.type = :filter OR t.name = :filter)";
                    $params[':filter'] = strtolower($filter);
                }
            }
        }

        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $sortOrder = 'DESC';
        $orderBy = 'i.created_at';

        if ($sort === 'oldest') {
            $orderBy = 'i.created_at';
            $sortOrder = 'ASC';
        } elseif ($sort === 'name_asc') {
            $orderBy = 'i.title';
            $sortOrder = 'ASC';
        } elseif ($sort === 'name_desc') {
            $orderBy = 'i.title';
            $sortOrder = 'DESC';
        }

        $sql .= " GROUP BY i.id ORDER BY $orderBy $sortOrder";
        
        // Only apply limit if NOT fetching by ID
        if (!$id) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }
            
    // Prepare statement for fetching data
    $stmt = $pdo->prepare($sql);
    
    if (!$id) {
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    }
    
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }

    $stmt->execute();
    $images = $stmt->fetchAll();

    // Process tags string back to array
    foreach ($images as &$image) {
        $image['tags'] = $image['tags_string'] ? explode(',', $image['tags_string']) : [];
        unset($image['tags_string']);
        
        // Ensure camelCase for frontend compatibility if needed, though simpler to keep DB snake_case 
        // and adjust frontend or map here.
        // The original mock data used 'aspectRatio'.
        $image['aspectRatio'] = $image['aspect_ratio'];
        unset($image['aspect_ratio']);
        
        // original used 'date' but DB has 'created_at'
        $image['date'] = $image['created_at'];
        unset($image['created_at']);
    }

    // Get total count for pagination info
    $countSql = "SELECT COUNT(DISTINCT i.id) as total 
                 FROM images i 
                 LEFT JOIN image_tags it ON i.id = it.image_id 
                 LEFT JOIN tags t ON it.tag_id = t.id";
    
    if (!empty($whereClauses)) {
        $countSql .= " WHERE " . implode(' AND ', $whereClauses);
    }

    $countStmt = $pdo->prepare($countSql);
    foreach ($params as $key => $value) {
        $countStmt->bindValue($key, $value);
    }
    $countStmt->execute();
    $total = $countStmt->fetch()['total'];

    echo json_encode([
        'data' => $images,
        'meta' => [
            'current_page' => $page,
            'per_page' => $limit,
            'total' => $total,
            'total_pages' => ceil($total / $limit)
        ]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>