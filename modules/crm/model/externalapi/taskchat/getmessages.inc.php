<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Model\ExternalApi\TaskChat;

use Crm\Model\ChatHistoryApi;
use Crm\Model\Orm\ChatHistory;
use Crm\Model\Orm\Task;
use Crm\Model\View\Manager as ViewManager;
use ExternalApi\Model\AbstractMethods\AbstractAuthorizedMethod;
use ExternalApi\Model\Exception as ApiException;

/**
 * Метод API, который возвращает сообщения в чате
 */
class GetMessages extends AbstractAuthorizedMethod
{
    const RIGHT_LOAD = 1;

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
            self::RIGHT_LOAD => t('Загрузка сообщений')
        ];
    }

    /**
     * Возвращает список из 20 сообщений чата в задаче
     *
     * @param string $token Авторизационный токен
     * @param integer $task_id ID задачи
     * @param integer $before_message_id ID сообщения, ранее которого необходимо вернуть сообщения
     * @param integer $after_message_id ID сообщения, после которого нужно вернуть сообщения. Используйте, если не задано $before_message_id
     * @param integer $mark_as_viewed Если 1, то сообщения будут помечены прочитанными после выборки. Если 0, то флаг прочтения сбрасываться не будет
     *
     * @return array
     * @example GET /api/methods/taskchat.getMessages?token=311211047ab5474dd67ef88345313a6e479bf616&task_id=4366
     *
     * Ответ:
     * <pre>
     * {
            "response": {
                "list": {
                    "messages": {
                        "2025-08-04": [
                            {
                                "type": "system",
                                "time": "18:17:24",
                                "message_id": "28",
                                "user": {
                                    "id": "2",
                                    "name": "Иванов Артем Петрович",
                                    "is_current_user": true
                                },
                                "message": "Задача <a href=\"/admin/crm-taskctrl/?do=edit&id=4366\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Выставить на витрину товары (4366)</a> изменена пользователем <a href=\"/admin/users-ctrl/?do=edit&id=2\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Иванов Артем Петрович</a> в 18:17:24",
                                "changes": [
                                    {
                                        "title": "Статус",
                                        "field": "status_id",
                                        "before": "Новая",
                                        "after": "Сделать"
                                    }
                                ]
                            },
                            {
                                "type": "message",
                                "time": "18:22:47",
                                "message_id": "32",
                                "user": {
                                    "id": "2",
                                    "name": "Иванов Артем Петрович",
                                    "is_current_user": true
                                },
                                "message": "Подскажите, что выставляем в первую очередь?"
                            },
                            {
                                "type": "message",
                                "time": "18:23:15",
                                "message_id": "33",
                                "user": {
                                    "id": "1",
                                    "name": "Петров Супервизор -",
                                    "is_current_user": false
                                },
                                "message": "Подарки (те, что на картинках во вложении) выставляем вначале",
                                "attachments": [
                                    {
                                        "name": "photo_2025-07-31_20-34-40.jpg",
                                        "size": "156135",
                                        "url": "/download-file/h/1fed27b219b14787cdb37bdcbfa024d3.jpg"
                                    }
                                ]
                            },
                            {
                                "type": "message",
                                "time": "18:23:26",
                                "message_id": "34",
                                "user": {
                                    "id": "2",
                                    "name": "Иванов Артем Петрович",
                                    "is_current_user": true
                                },
                                "message": "Хорошо",
                                "reply_to": {
                                    "message_id": "33",
                                    "user": {
                                        "id": "1",
                                        "name": "Петров Супервизор -"
                                    },
                                    "message": "Подарки (те, что на картинках во вложении) выставляем вначале"
                                }
                            }
                        ],
                        "2025-08-05": [
                            {
                                "type": "message",
                                "time": "11:50:37",
                                "message_id": "35",
                                "user": {
                                    "id": "2",
                                    "name": "Иванов Артем Петрович",
                                    "is_current_user": true
                                },
                                "message": "fgsdfgs\nsgdfg",
                                "attachments": [
                                    {
                                        "name": "chat-poster.jpg",
                                        "size": "55796",
                                        "url": "/download-file/h/cf1a46b8d7261c6dde743e3cfd576a59.jpg"
                                    }
                                ]
                            },
                            {
                                "type": "message",
                                "time": "11:50:39",
                                "message_id": "36",
                                "user": {
                                    "id": "2",
                                    "name": "Иванов Артем Петрович",
                                    "is_current_user": true
                                },
                                "message": "fgsdfgsd"
                            }
                        ],
                        "2025-08-08": [
                            {
                                "type": "system",
                                "time": "15:23:57",
                                "message_id": "37",
                                "user": {
                                    "id": "2",
                                    "name": "Иванов Артем Петрович",
                                    "is_current_user": true
                                },
                                "message": "Задача <a href=\"/admin/crm-taskctrl/?do=edit&id=4366\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Выставить на витрину товары (4366)</a> изменена пользователем <a href=\"/admin/users-ctrl/?do=edit&id=2\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Иванов Артем Петрович</a> в 15:23:57",
                                "changes": [
                                    {
                                        "title": "Создатель задачи",
                                        "field": "creator_user_id",
                                        "before": "Иванов Артем Петрович(2)",
                                        "after": "(0)"
                                    },
                                    {
                                        "title": "Наблюдатели",
                                        "field": "observer_users_id",
                                        "before": "[]",
                                        "after": "[\"2\"]"
                                    }
                                ]
                            },
                            {
                                "type": "system",
                                "time": "15:25:20",
                                "message_id": "38",
                                "user": {
                                    "id": "2",
                                    "name": "Иванов Артем Петрович",
                                    "is_current_user": true
                                },
                                "message": "Задача <a href=\"/admin/crm-taskctrl/?do=edit&id=4366\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Выставить на витрину товары (4366)</a> изменена пользователем <a href=\"/admin/users-ctrl/?do=edit&id=2\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Иванов Артем Петрович</a> в 15:25:20",
                                "changes": [
                                    {
                                        "title": "Исполнитель задачи",
                                        "field": "implementer_user_id",
                                        "before": "Иванов Артем Петрович(2)",
                                        "after": "(0)"
                                    }
                                ]
                            }
                        ],
                        "2025-08-10": [
                            {
                                "type": "system",
                                "time": "14:54:50",
                                "message_id": "46",
                                "user": {
                                    "id": "2",
                                    "name": "Иванов Артем Петрович",
                                    "is_current_user": true
                                },
                                "message": "Задача <a href=\"/admin/crm-taskctrl/?do=edit&id=4366\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Выставить на витрину товары (4366)</a> изменена пользователем <a href=\"/admin/users-ctrl/?do=edit&id=2\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Иванов Артем Петрович</a> в 14:54:50",
                                "changes": [
                                    {
                                        "title": "Чек-листы",
                                        "field": "checklist",
                                        "before": null,
                                        "after": null,
                                        "summary": "У чеклиста «Товары» отмечено 2 пункта"
                                    }
                                ]
                            },
                            {
                                "type": "system",
                                "time": "15:03:42",
                                "message_id": "47",
                                "user": {
                                    "id": "2",
                                    "name": "Иванов Артем Петрович",
                                    "is_current_user": true
                                },
                                "message": "Задача <a href=\"/admin/crm-taskctrl/?do=edit&id=4366\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Выставить на витрину товары (4366)</a> изменена пользователем <a href=\"/admin/users-ctrl/?do=edit&id=2\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Иванов Артем Петрович</a> в 15:03:42",
                                "changes": [
                                    {
                                        "title": "Доп.поля",
                                        "field": "custom_fields",
                                        "before": "Комментарий:",
                                        "after": "Комментарий:123"
                                    }
                                ]
                            }
                        ],
                        "2025-08-11": [
                            {
                                "type": "system",
                                "time": "20:48:20",
                                "message_id": "48",
                                "user": {
                                    "id": "2",
                                    "name": "Иванов Артем Петрович",
                                    "is_current_user": true
                                },
                                "message": "Задача <a href=\"/admin/crm-taskctrl/?do=edit&id=4366\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Выставить на витрину товары (4366)</a> изменена пользователем <a href=\"/admin/users-ctrl/?do=edit&id=2\" class=\"crud-edit\" data-crud-dialog-width=\"90%\" data-crud-dialog-height=\"90%\">Иванов Артем Петрович</a> в 20:48:20",
                                "changes": [
                                    {
                                        "title": "Чек-листы",
                                        "field": "checklist",
                                        "before": null,
                                        "after": null,
                                        "summary": "У чеклиста «Товары» отменены 2 пункта"
                                    },
                                    {
                                        "title": "Доп.поля",
                                        "field": "custom_fields",
                                        "before": "Комментарий:123",
                                        "after": "Комментарий:hello"
                                    }
                                ]
                            }
                        ]
                    },
                    "first_id": "25",
                    "last_id": "48"
                }
            }
        }
     * </pre>
     */
    public function process($token,
                            $task_id,
                            $before_message_id = null,
                            $after_message_id = null,
                            $mark_as_viewed = 1)
    {
        $task = new Task($task_id);
        if (!$task['id']) {
            throw new ApiException(t('Задача не найдена'), ApiException::ERROR_OBJECT_NOT_FOUND);
        }

        if ($mark_as_viewed) {
            $chat_history = new ChatHistory();
            ViewManager::obj()->setEntity($task)
                ->markAllAsViewed(trim(str_replace('crm-', '', $chat_history->getShortAlias())));
        }

        $messages = ChatHistoryApi::getChatHistoryByTask($task,
            $before_message_id ?: null,
            $after_message_id ?: null);

        return [
            'response' => [
                'list' => $messages,
            ]
        ];
    }
}