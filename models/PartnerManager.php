<?php

class PartnerManager extends Model{
    protected $_table = "partners";
    protected $_obj = "Partners";

    public function __construct() {
        //
    }

    public function getPartner($id) {
        return $this->getById($id);
    }

    public function getPartnersBy(array $by, ?int $limit = null) {
        return $this->getBy($by, $limit);
    }

    public function countPartners() : int {
        $sql = $this->getDb()->prepare("SELECT COUNT(*) FROM partners");
        $sql->execute([]);
        return (int) $sql->fetchColumn(0);
    }

    public function Link_today(){
        try {
            $stmt = $this->getDb()->prepare("SELECT COUNT(*) AS count FROM shortlinks WHERE DATE(created_at) = CURDATE()");
            $stmt->execute();
            return (int) $stmt->fetchColumn(0);
        } catch (PDOException $e) {
            return  0;
        }
    }
}