<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Model\ExternalApi\Task;

use Crm\Model\Orm\Status;
use Crm\Model\Orm\Task;
use ExternalApi\Model\AbstractMethods\AbstractAuthorizedMethod;
use ExternalApi\Model\Exception as ApiException;

/**
 * Метод API, изменяет статус задачи
 */
class ChangeStatus extends AbstractAuthorizedMethod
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
            self::RIGHT_UPDATE => t('Изменение статуса')
        ];
    }

    /**
     * Изменяет статус задач
     *
     * @param string $token Авторизационный токен
     * @param array $task_ids Массив ID задач
     * @param integer $status_id ID статуса
     * @return array
     * @example GET /api/methods/task.changeStatus?token=311211047ab5474dd67ef88345313a6e479bf616&task_ids[]=4203&status_id=2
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
    public function process($token, $task_ids, $status_id)
    {
        foreach($task_ids as $task_id) {
            $task = new Task($task_id);
            if (!$task['id']) {
                throw new ApiException(t('Задача %0 не найдена', [$task['id']]), ApiException::ERROR_OBJECT_NOT_FOUND);
            }

            $status = new Status($status_id);
            if (!$status['id'] || $status['object_type_alias'] != 'crm-task') {
                throw new ApiException(t('Не найден статус с таким ID'), ApiException::ERROR_WRONG_PARAM_VALUE);
            }

            $task['status_id'] = $status_id;

            if (!$task->update()) {
                throw new ApiException(t('Не удалось обновить статус задачи %0. %1', [$task['id'], $task->getErrorsStr()]), ApiException::ERROR_WRITE_ERROR);
            }
        }

        return [
            'response' => [
                'success' => true
            ]
        ];
    }
}