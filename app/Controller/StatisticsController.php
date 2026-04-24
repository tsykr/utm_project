<?php

class StatisticsController extends AppController {

    public $uses = ['UtmDatum'];

    public function utm_list() {
        $page = isset($this->request->query['page']) ? (int)$this->request->query['page'] : 1;
        $limit = 5;
        $offset = ($page - 1) * $limit;

        // Получаем ВСЕ уникальные source через query
        $allSources = $this->UtmDatum->query(
            'SELECT DISTINCT source FROM utm_data ORDER BY source ASC'
        );
        $allSourceList = array_column(array_column($allSources, 'utm_data'), 'source');

        $totalSources = count($allSourceList);
        $totalPages = ceil($totalSources / $limit);

        // Берём только нужную страницу
        $sourceList = array_slice($allSourceList, $offset, $limit);

        // Получаем данные только для source текущей страницы
        $rows = $this->UtmDatum->find('all', [
            'conditions' => ['source' => $sourceList],
            'fields'     => ['source', 'medium', 'campaign', 'content', 'term'],
            'group'      => ['source', 'medium', 'campaign', 'content', 'term'], // убирает дубли
            'order'      => ['source' => 'ASC'],
        ]);

        // Строим дерево
        $tree = [];
        foreach ($rows as $row) {
            $r = $row['UtmDatum'];
            $tree[$r['source']][$r['medium']][$r['campaign']][$r['content'] ?? 'NULL'][] = $r['term'] ?? 'NULL';
        }

        $this->set(compact('tree', 'page', 'totalPages'));
    }
}
