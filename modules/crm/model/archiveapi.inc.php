<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Model;

use RS\Orm\Request;
use Crm\Model\Orm\Archive;

class ArchiveApi
{
    /**
     * Скрывает или показывает объект на Kanban
     *
     * @param $type
     * @param $entity_id
     * @param $user_id
     * @param $hide
     * @return void
     */
    public static function setHidden($type, $entity_id, $user_id, $hide)
    {
        if ($hide) {
            $hidden = new Archive();
            $hidden['type'] = $type;
            $hidden['entity_id'] = $entity_id;
            $hidden['user_id'] = $user_id;
            $hidden->insert();
        } else {
            Request::make()
                ->delete()
                ->from(new Archive())
                ->where(array(
                    'type'      => $type,
                    'entity_id' => $entity_id,
                    'user_id'   => $user_id
                ))->exec();
        }
    }

    /**
     * Проверяет скрыт ли объект для пользователя
     *
     * @param $type
     * @param $entity_id
     * @param $user_id
     * @return bool
     */
    public static function isHiddenForUser($type, $entity_id, $user_id)
    {
        $hidden = Archive::loadByWhere([
            'type'      => $type,
            'entity_id' => $entity_id,
            'user_id'   => $user_id
        ]);

        return (bool)$hidden['entity_id'];
    }
}