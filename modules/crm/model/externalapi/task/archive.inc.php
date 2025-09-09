<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Model\ExternalApi\Task;

use Crm\Model\Orm\Task;
use ExternalApi\Model\AbstractMethods\AbstractAuthorizedMethod;
use ExternalApi\Model\Exception as ApiException;

/**
 * Метод API, перемещает/извлекает задачу в архив/из архива
 */
class Archive extends AbstractAuthorizedMethod
{
    const RIGHT_UPDATE = 1;

    /**
     * Возвращает комментарии к кодам прав доступа
     *
     * @return [
     *     КОД => КОММЕНТАРИЙ,
     *     КОД => КОММЕНТАРИЙ,
     *     ...
     * ]
     */
    public function getRightTitles()
    {
        return [
            self::RIGHT_UPDATE => t('Перемещение/извлечение задачи из архива')
        ];
    }

    /**
     * Помещает/извлекает задачи в архив/из архива
     *
     * @param string $token Авторизационный токен
     * @param array $task_ids Массив ID задач
     * @param integer $archive 1 или 0. Если 1, то поместить в архив. Если 0, то извлечь из архива.
     *
     * @return array
     * @example GET /api/methods/task.archive?token=311211047ab5474dd67ef88345313a6e479bf616&task_ids[]=4203&archive=1
     *
     * Ответ:
     * <pre>
     * {
     *      "response": {
     *          "success": true
     *      }
     * }
     *  </pre>
     */
    public function process($token, $task_ids, $archive)
    {
        foreach($task_ids as $task_id) {
            $task = new Task($task_id);
            if (!$task['id']) {
                throw new ApiException(t('Задача %0 не найдена', [$task['id']]), ApiException::ERROR_OBJECT_NOT_FOUND);
            }

            $task['is_archived'] = $archive;
            if (!$task->update()) {
                throw new ApiException(t('Не удалось обновить задачу %0. %1', [$task['id'], $task->getErrorsStr()]), ApiException::ERROR_WRITE_ERROR);
            }
        }

        return [
            'response' => [
                'success' => true
            ]
        ];
    }
}