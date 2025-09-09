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
 * Метод API, который удаляет задачу
 */
class Delete extends AbstractAuthorizedMethod
{
    const RIGHT_DELETE = 1;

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
            self::RIGHT_DELETE => t('Удаление задачи')
        ];
    }

    /**
     * Удаляет задачи
     *
     * @param string $token Авторизационный токен
     * @param array $task_ids Массив из ID задач
     * @return array
     * @example GET /api/methods/task.delete?token=311211047ab5474dd67ef88345313a6e479bf616&task_ids[]=4203
     *
     * Ответ:
     * <pre>
     *  {
            "response": {
                "success": true
            }
        }
     * </pre>
     */
    public function process($token, $task_ids)
    {
        foreach($task_ids as $task_id) {
            $task = new Task($task_id);
            if (!$task['id']) {
                throw new ApiException(t('Задача %0 не найдена', [$task_id]), ApiException::ERROR_OBJECT_NOT_FOUND);
            }

            if (!$task->delete()) {
                throw new ApiException(t('Не удалось удалить задачу %0: %1', [$task_id, $task->getErrorsStr()]), ApiException::ERROR_WRITE_ERROR);
            }
        }

        return [
            'response' => [
                'success' => true
            ]
        ];
    }
}