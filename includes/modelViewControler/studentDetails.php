<?php
if ($_SERVER['REQUEST_METHOD'] === "GET" && isset($_GET['page'])) {
    $pageNumber = isset($_GET['page']) ? intval($_GET['page']) :1;

    $pageSize = 2;

    $offset =  ($pageNumber - 1) * $pageSize;
    require_once('userController.php');
    $userController = new UserTeacherController();
    try {
        $data = $userController->getStudentListAdmin($pageSize , $offset);
        $totalCount = $userController->getTotalCount();
        // print_r($data);

        $response = [
            'data' => $data,
            'totalPages' => $totalCount
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
    } catch (Exception $th) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
    
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
}