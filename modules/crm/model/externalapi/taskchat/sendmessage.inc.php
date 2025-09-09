<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Model\ExternalApi\TaskChat;

use Crm\Config\ModuleRights;
use Crm\Model\ChatHistoryApi;
use Crm\Model\Orm\Task;
use ExternalApi\Model\AbstractMethods\AbstractAuthorizedMethod;
use RS\AccessControl\Rights;
use ExternalApi\Model\Exception as ApiException;

/**
 * Метод API, который отправляет одно сообщение в чат
 */
class SendMessage extends AbstractAuthorizedMethod
{
    const RIGHT_SEND = 1;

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
            self::RIGHT_SEND => t('Отправка сообщений')
        ];
    }

    /**
     * Отправляет одно сообщение в чат по задаче
     *
     * @param string $token Авторизационный токен
     * @param integer $task_id ID задачи
     * @param string $message Сообщение
     * @param integer $reply_to_id ID сообщения, на которое дается ответ
     * @param array $attachments массив с идентификаторами вложений
     *
     * @return array
     * @example POST /api/methods/taskchat.sendMessage?token=311211047ab5474dd67ef88345313a6e479bf616&task_id=4366&message=Hello-world
     *
     * Ответ:
     * <pre>
     *  {
            "response": {
                "message": {
                    "type": "user",
                    "message": "Hello-world",
                    "message_id": 49,
                    "time": "20:58:18",
                    "user": {
                        "id": "2",
                        "name": "Иванов Артем Петрович",
                        "is_current_user": true
                    }
                }
            }
        }
     * </pre>
     *
     */
    public function process($token, $task_id, $message, $reply_to_id = null, $attachments = [])
    {
        if ($access_error = Rights::CheckRightError($this, ModuleRights::TASK_CHAT_UPDATE)) {
            throw new ApiException($access_error, ApiException::ERROR_METHOD_ACCESS_DENIED);
        }

        $task = new Task($task_id);
        if (!$task['id']) {
            throw new ApiException(t('Задача не найдена'), ApiException::ERROR_OBJECT_NOT_FOUND);
        }

        $entryData = ChatHistoryApi::writeMessage($task, $message, $reply_to_id, $attachments);

        return [
            'response' => [
                'message' => $entryData
            ]
        ];
    }
}