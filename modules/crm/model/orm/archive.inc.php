<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Model\Orm;

use RS\Orm\AbstractObject;
use RS\Orm\Type;

class Archive extends AbstractObject
{
    protected static
        $table = 'crm_archive';

    function _init()
    {
        $this->getPropertyIterator()->append([
            'type' => new Type\Varchar([
                'description' => t('Тип объекта'),
                'maxLength' => 50
            ]),
            'entity_id' => new Type\Integer([
                'description' => t('ID объекта')
            ]),
            'user_id' => new Type\Integer([
                'description' => t('ID пользователя')
            ]),
        ]);

        $this->addIndex(['user_id', 'entity_id'], self::INDEX_UNIQUE);
    }
}