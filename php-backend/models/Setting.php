<?php
class Setting
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "
            SELECT 
                s.*,
                GROUP_CONCAT(
                    JSON_OBJECT(
                        'id', sn.id,
                        'name', sn.name,
                        'url', sn.url,
                        'icon', sn.icon
                    )
                ) as social_networks
            FROM settings s
            LEFT JOIN social_networks sn ON sn.setting_id = s.id
            GROUP BY s.id
            LIMIT 1
        ";

        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetch();

        if ($result && isset($result['social_networks'])) {
            $result['social_networks'] = json_decode('[' . $result['social_networks'] . ']', true);
        }

        return $result;
    }
    public function get($field = 'name')
    {
        $stmt = $this->pdo->query("SELECT `$field` FROM settings LIMIT 1");
        return $stmt->fetch();
    }

}