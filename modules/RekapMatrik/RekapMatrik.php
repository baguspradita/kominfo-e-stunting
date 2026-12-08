<?php

class RekapMatrik extends Database
{
    public function __construct($public = null)
    {
        $params = !empty($_POST) ? $_POST : $_GET;
        $isPublic = ($public === null)
            ? (isset($params['option']) && $params['option'] === 'PUBLIC')
            : (bool)$public;

        if ($isPublic) {
            parent::__construct(true);
        } else {
            parent::__construct();
        }
    }

    private function getParams()
    {
        return !empty($_POST) ? $_POST : $_GET;
    }

    private function buildSqlSearchingCriteria($keywords, $findField, &$params)
    {
        $arrayKata = explode(' ', strtolower($keywords));
        $queryCriteria = [];
        $i = 0;
        foreach ($arrayKata as $hasil) {
            $hasil = trim($hasil);
            if ($hasil === '') {
                continue;
            }
            $criteria = [];
            foreach ($findField as $fieldName) {
                $paramName = 'search_' . $i++;
                $criteria[] = "LOWER($fieldName) LIKE :$paramName";
                $params[$paramName] = '%' . $hasil . '%';
            }
            if (!empty($criteria)) {
                $queryCriteria[] = '(' . implode(' OR ', $criteria) . ')';
            }
        }
        return implode(' AND ', $queryCriteria);
    }

    public function admin_list($return = false)
    {
        $params = $this->getParams();
        $sqlParams = [];

        $baseSql = "SELECT instansi, COUNT(*) jml
                    FROM data_pilah
                    WHERE aktif = 1 AND instansi IS NOT NULL AND TRIM(instansi) != ''";
        $baseCountSql = "SELECT COUNT(*) FROM (SELECT instansi FROM data_pilah WHERE aktif = 1 AND instansi IS NOT NULL AND TRIM(instansi) != '' GROUP BY instansi) x";

        $where = '';
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], ['instansi', 'jml'], $sqlParams);
            if ($criteria !== '') {
                $where = ' HAVING ' . $criteria;
            }
        }

        $sql = $baseSql . ' GROUP BY instansi' . $where;
        $count = (int)$this->dbDataGetValue($baseCountSql, []);

        $sql .= ' ORDER BY jml DESC, instansi ASC';

        if (isset($params['start'])) {
            $start = (int)$params['start'];
            $limit = (int)$params['length'];
            if ($limit === -1) {
                $limit = 100000;
            }
            $sql .= " LIMIT $start,$limit ";
        }

        $arrayData = $this->dbDataSelectAndReturnAll($sql, $sqlParams, true);
        if ($return) {
            return $arrayData;
        }

        if ($where !== '') {
            $sqlFiltered = $baseSql . ' GROUP BY instansi' . $where;
            $filtered = (int)$this->dbDataGetValue(
                "SELECT COUNT(*) FROM ($sqlFiltered) y",
                $sqlParams
            );
        } else {
            $filtered = $count;
        }

        $array = [];
        $array['recordsTotal'] = $count;
        $array['recordsFiltered'] = $filtered;
        $array['draw'] = isset($params['draw']) ? (int)$params['draw'] : 1;
        $array['data'] = (array)$arrayData;
        echo json_encode($array);
    }
}
