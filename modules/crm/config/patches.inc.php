<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Config;

use Crm\Model\Orm\Archive;
use Crm\Model\Orm\Deal;
use Crm\Model\Orm\Task;
use RS\Cache\Cleaner;
use RS\Config\Loader;
use RS\Module\AbstractPatches;
use RS\Orm\Request;
use RS\Orm\Type;

class Patches extends AbstractPatches
{
    /**
     * Возвращает массив имен патчей.
     * В классе должны быть пределены методы:
     * beforeUpdate<ИМЯ_ПАТЧА> или
     * afterUPDATE<ИМЯ_ПАТЧА>
     *
     * @return array
     */
    function init()
    {
        return [
            '405',
            '4013',
            '6028',
            '6029',
            '6032',
        ];
    }

    /**
     * Удаляем и заново создаем таблицу скрытых элементов на kanban
     */
    function beforeUpdate6032()
    {
        $archive = new Archive();
        $archive->dropTable();

        $archive->getPropertyIterator()->offsetUnset('id');
        $archive->getPropertyIterator()->offsetUnset('date_of_create');
        $archive->getPropertyIterator()->offsetUnset('is_archived');
        $archive->getPropertyIterator()->append([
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

        $archive->addIndex(['user_id', 'entity_id'], $archive::INDEX_UNIQUE);
        $archive->dbUpdate();
    }

    /**
     * Добавляем поле, которое хранит список пользователей, которые просмотрели данную задачу
     */
    function beforeUpdate6029()
    {
        $task = new Task();
        $task->getPropertyIterator()->append([
            'viewed_users' => new Type\Text([
                'description' => t('Список пользователей-исполнителей, которые просмотрели данную задачу'),
            ]),
        ]);
        $task->dbUpdate();
    }

    /**
     * Очищаем кэш сгенерированных шаблонов, чтобы применились изменения к форме задачи в административной панели.
     * Добавляем поле "дата обновления" к сделке
     */
    function beforeUpdate6028()
    {
        $deal = new Deal();
        $deal->getPropertyIterator()->append([
            'date_of_update' => new Type\Datetime([
                'description' => t('Дата обновления'),
            ]),
        ]);
        $deal->dbUpdate();

        Cleaner::obj()->clean(Cleaner::CACHE_TYPE_AUTOTPL);
    }

    /**
     * Устанавливаем сортировочный индекс по умолчанию
     */
    function afterUpdate405()
    {
        Request::make()
            ->update(new Task)
            ->set('board_sortn = id')
            ->where('board_sortn IS NULL')
            ->exec();

        Request::make()
            ->update(new Deal)
            ->set('board_sortn = id')
            ->where('board_sortn IS NULL')
            ->exec();
    }

    /**
     * Устанавливает секретный ключ по умолчанию
     */
    function afterUpdate4013()
    {
        $config = Loader::byModule($this);
        if (!$config['tel_secret_key']) {
            $config['tel_secret_key'] = md5(\Setup::$SECRET_KEY . '- TELEPHONY SECRET -' . \Setup::$SECRET_SALT);
            $config->update();
        }
    }
}