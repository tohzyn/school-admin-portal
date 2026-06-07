<?php
require_once 'UserModel.php';
class SearchContoller extends UserModel
{
   
    private $search;
    public $studentData;
 
public function getSearch($search) {
    $this->search = trim($search);
    if ($this->emptyInput($this->search) == false) {
        if (isset($_SERVER['HTTP_REFERER'])) {
            $referers = $_SERVER['HTTP_REFERER'];
            $host = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);
            if ($host === 'localhost') {
                header("Location: $referers?error=emptyInput&");
                exit;
            }
            header('Location: index.php?errorOccuourd');
        }
    }
    $regSearch = "%".$this->search."%";
    $data = $this->studentDetailSearch($regSearch);

    $this->studentData = $data;

}
public function getTeacherSearch($search) {
    $this->search = trim($search);
    if ($this->emptyInput($this->search) == false) {
        if (isset($_SERVER['HTTP_REFERER'])) {
            $referers = $_SERVER['HTTP_REFERER'];
            $host = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);
            if ($host === 'localhost') {
                header("Location: $referers?error=emptyInput&");
                exit;
            }
            header('Location: index.php?errorOccuourd');
        }
    }
    $regSearch = "%".$this->search."%";
    $data = $this->teachersDetailSearch($regSearch);

    $this->studentData = $data;

}

private function emptyInput () {
    $result =  null;
    if (empty($this->search)) {
        $result = false;
    } else {
        $result = true;
    }
    return $result;

}
}
