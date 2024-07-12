<?php
    abstract class Model {
        private static $db;
        protected $_table = null;
        protected $_obj = null;
        private static function setDb() {
            self::$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS);
            self::$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
        }
        
        protected function getDb() {
            if(self::$db == null) self::setDb();
            return self::$db;
        }

        protected function getAll() {
            $var = [];
            $req = self::getDb()->prepare("SELECT * FROM `".$this->_table."`".(method_exists($this, "getId") ? 'ORDER BY `id` DESC' : ''));
            $req->execute();
            while($data = $req->fetch(PDO::FETCH_ASSOC)) {
                $var[] = new $this->_obj($data, false);
            }
            $req->closeCursor();
            return $var;
        }

        protected function getById($id) {
            $req = self::getDb()->prepare("SELECT * FROM `".$this->_table."` WHERE `id` = ?");
            $req->execute([$id]);
            if($req->rowCount() < 1) return null;
            return new $this->_obj($req->fetch(PDO::FETCH_ASSOC));
        }

        protected function deleteById($id) : bool {
            $sql = $this->getDb()->prepare("DELETE FROM `$this->_table` WHERE `id` = :id");
            $sql->execute([":id"=>$id]);
            return (bool) $sql->rowCount();
        }

        public function cleanUnwantedParams(array &$parameters) : Array {
            foreach($parameters as $name=>$value) {
                if(!method_exists(new $this->_obj($parameters), "set_$name")) {
                    unset($parameters[$name]);
                }
            }
            return $parameters;
        }

        protected function sqlQueryParameters(&$query, $parameters, &$values) : void {
            foreach($parameters as $name=>$value) {
                if($value == null) {
                    $query .= "`$name` IS NULL AND ";
                } else {
                    $query .= "`$name` = :$name AND ";
                    $values[$name] = (is_array($value) ? json_encode($value) : $value);
                }
            }
        }

        protected function updateById($id, array $parameters) : bool {
            try {
                unset($parameters["id"]);
                $parameters = $this->cleanUnwantedParams($parameters);
                $updates = [];
                $query = "UPDATE `$this->_table` SET ";
                $this->sqlQueryParameters($query, $parameters, $updates);
                $query = substr($query, 0, strlen($query)-1)." WHERE `id` = :id";
                $sql = $this->getDb()->prepare($query);
                $sql->execute(array_merge(["id"=>$id], $updates));
            } catch(Exception $e) {
                return false;
            }
            return (bool) $sql->rowCount();
        }

        protected function updateWhere(array $parameters, array $where = [], int $limit = 1) : bool {
            try {
                unset($parameters["id"]);
                $parameters = $this->cleanUnwantedParams($parameters);
                $where = $this->cleanUnwantedParams($where);
                $updates = [];
                $query = "UPDATE `$this->_table` SET ";
                $this->sqlQueryParameters($query, $parameters, $updates);
                $whereClause = " WHERE ";
                foreach($parameters as $name=>$value) {
                    $count =0;
                    $tmpName = $name;
                    while(isset($updates[$name])) {
                        $count++;
                        $tmpName = $name.$count;
                    }
                    $whereClause .= "`$name` = :$tmpName,";
                    $updates[$tmpName] = (is_array($value) ? json_encode($value) : $value);
                }
                $query = substr($query, 0, strlen($query)-1).(strlen($whereClause) > 7 ? substr($whereClause, 0, strlen($whereClause)-1) : '').($limit != null ? ' LIMIT '.$limit : '');
                $sql = $this->getDb()->prepare($query);
                $sql->execute($updates);
            } catch(Exception $e) {
                return false;
            }
            return (bool) $sql->rowCount();
        }
        
        protected function insert(array $parameters, bool $returnLastInsertId = TRUE) : int {
            try {
                $parameters = $this->cleanUnwantedParams($parameters);
                $query = "INSERT INTO `$this->_table` ";
                $columns = $values = "(";
                foreach($parameters as $name=>$value) {
                    $columns .= $name.",";
                    $values .= ":".$name.",";
                    $parametersForSql[":$name"] = (is_array($value) ? json_encode($value) : $value);
                }
                $columns = substr($columns, 0, strlen($columns)-1).")";
                $values = substr($values, 0, strlen($values)-1).")";
                $query .= "$columns VALUES$values";
                $sql = $this->getDb()->prepare($query);
                $sql->execute($parametersForSql);
            } catch(Exception $e) {
                return 0;
            }
            return ($returnLastInsertId ? $this->getDb()->lastInsertId() : $sql->rowCount());
        }
        protected function deleteBy(array $by, $limit = null) : bool {
            $objects = [];
            $by = $this->cleanUnwantedParams($by);
            $wheres = [];
            $query = "DELETE FROM `$this->_table` WHERE ";
            $this->sqlQueryParameters($query, $by, $wheres);
            $query = substr($query, 0, strlen($query)-strlen(" AND "));
            $sql = $this->getDb()->prepare($query.($limit != null ? ' LIMIT '.$limit : ''));
            $sql->execute($wheres);
            return (bool) $sql->rowCount();
        }
        protected function getBy(array $by, $limit = null) : Array {
            $objects = [];
            $by = $this->cleanUnwantedParams($by);
            $wheres = [];
            $query = "SELECT * FROM `$this->_table` WHERE ";
            /*foreach($by as $name=>$value) {
                if($value == null) {
                    $query .= "`$name` IS NULL AND ";
                } else {
                    $query .= "`$name` = :$name AND ";
                    $wheres[$name] = (is_array($value) ? json_encode($value) : $value);
                }
            }*/
            $this->sqlQueryParameters($query, $by, $wheres);
            $query = substr($query, 0, strlen($query)-strlen(" AND "));
            $sql = $this->getDb()->prepare($query.($limit != null ? ' LIMIT '.$limit : ''));
            $sql->execute($wheres);
            while($cols=$sql->fetch(PDO::FETCH_ASSOC)) {
                $objects[] = new $this->_obj($cols);
            }
            return $objects;
        }
        protected function countBy(array $by) : int {
            $objects = [];
            $by = $this->cleanUnwantedParams($by);
            $wheres = [];
            $query = "SELECT COUNT(*) FROM `$this->_table` WHERE ";
            $this->sqlQueryParameters($query, $by, $wheres);
            $query = substr($query, 0, strlen($query)-strlen(" AND "));
            $sql = $this->getDb()->prepare($query);
            $sql->execute($wheres);
            return $sql->fetchColumn(0);
        }
    }
?>