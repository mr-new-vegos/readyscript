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
use ExternalApi\Model\Utils;
use ExternalApi\Model\Validator\ValidateArray;
use RS\Helper\Tools;

/**
 * Метод API, который позволяет создавать/изменять задачу
 */
class Save extends AbstractAuthorizedMethod
{
    const RIGHT_SAVE = 'save';

    protected $validator_task;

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
            self::RIGHT_SAVE => t('Сохранение задачи')
        ];
    }

    /**
     * Загружает или создает объект Задачи
     *
     * @return Task
     */
    protected function loadTask($data)
    {
        if (empty($data['id'])) {
            //Генерируем новый отрицательный временный ID
            $data['id'] = '-1'.Tools::generatePassword(8,range(0,9));
        }

        if ($data['id'] > 0) {
            $task = new Task($data['id']);
            if (!$task['id']) {
                throw new ApiException(t('Задача не найдена'), ApiException::ERROR_OBJECT_NOT_FOUND);
            }
        } else { //У заказа временный отрицательный ID, значит это новый заказ, еще не сохраненный
            $task = new Task();
            $task['id'] = $data['id'];
            $task['_tmpid'] = $data['id'];
        }

        return $task;
    }

    /**
     *
     *
     * @return ValidateArray
     */
    protected function getTaskDataValidator()
    {
        if ($this->validator_task === null) {
            $this->validator_task = new ValidateArray([
                'id' => [
                    '@title' => t('ID заказа'),
                    '@type' => 'integer',
                    '@require' => true
                ],
                'task_num' => [
                    '@title' => t('Номер задачи'),
                    '@type' => 'string',
                ],
                'links' => [
                    '@title' => t('Связь с другими объектами'),
                    '@type' => 'array',
                ],
                'title' => [
                    '@title' => t('Суть задачи'),
                    '@type' => 'string',
                ],
                'status_id' => [
                    '@title' => t('ID статуса'),
                    '@type' => 'integer',
                ],
                'type_id' => [
                    '@title' => t('Тип задачи'),
                    '@type' => 'integer',
                ],
                'description' => [
                    '@title' => t('Описание задачи'),
                    '@type' => 'string',
                ],
                'date_of_create' => [
                    '@title' => t('Дата создания'),
                    '@type' => 'string',
                ],
                'date_of_planned_end' => [
                    '@title' => t('Планируемая дата завершения задачи'),
                    '@type' => 'string',
                ],
                'date_of_end' => [
                    '@title' => t('Фактическая дата завершения задачи'),
                    '@type' => 'string',
                ],
                'creator_user_id' => [
                    '@title' => t('Создатель задачи'),
                    '@type' => 'integer',
                ],
                'implementer_user_id' => [
                    '@title' => t('Исполнитель задачи'),
                    '@type' => 'integer',
                ],
                'collaborator_users_id' => [
                    '@title' => t('Соисполнители'),
                    '@type' => 'array',
                ],
                'observer_users_id' => [
                    '@title' => t('Наблюдатели'),
                    '@type' => 'array',
                ],
                'checklist' => [
                    '@title' => t('Чек-листы'),
                    '@type' => 'array',
                ],
                'custom_fields' => [
                    '@title' => t('Произвольные поля'),
                    '@type' => 'array',
                ],
                'expiration_notice_time' => [
                    '@title' => t('Уведомить исполнителя о скором истечении срока выполнении задачи за...'),
                    '@type' => 'integer',
                ],
                'is_archived' => [
                    '@title' => t('Задача архивная?'),
                    '@type' => 'integer',
                ],
            ]);
        }

        $this->validator_task->setDontCheckExtraKeys(true);
        return $this->validator_task;
    }

    /**
     * Форматирует комментарий, полученный из PHPDoc
     *
     * @param string $text - комментарий
     * @return string
     */
    protected function prepareDocComment($text, $lang)
    {
        $text = parent::prepareDocComment($text, $lang);

        $validator_task = $this->getTaskDataValidator();
        $text = preg_replace_callback('/\#data-task-info/', function() use($validator_task) {
            return $validator_task->getParamInfoHtml();
        }, $text);

        return $text;
    }

    /**
     * Проверяет входящие данные
     *
     * @param array $data
     * @param Task $task
     * @return void
     */
    private function validateData(array $data, Task $task)
    {
        $this->getTaskDataValidator()->validate('data', $data, $this->method_params);
    }

    /**
     * Заполняет заказ данными
     *
     * @param array $data
     * @param Task $task
     * @return void
     */
    protected function fillData($data, $task)
    {
        //Оставляем для задачи только ключи, присутствующие в схеме валидации
        $data = array_intersect_key($data, array_flip(array_keys($this->getTaskDataValidator()->getSchema())));
        unset($data['id']);
        $task->getFromArray($data);
    }

    /**
     * Сохраняет одну задачу
     * ---
     * Для создания новой задачи, сперва следует получить шаблон с помощью метода task.get, с параметром task_id=0
     * Полученные сведения можно дополнить, а затем отправить в параметре data.
     *
     * Для изменения существующей задачи, следует получить ее с помощью метода task.get, с параметром task_id > 0
     *
     * @param string $token Авторизационный токен
     * @param array $data Данные задачи. Нужно использовать данные от метода task.get
     * Если data.id <= 0, то это означает, что задачу нужно создать
     * Если data.id > 0, то это означает, что задачу нужно изменить
     * #data-task-info
     *
     * @return array Возвращает полный объект задачи в случае успеха
     * @example POST /api/methods/task.save?token=311211047ab5474dd67ef88345313a6e479bf616
     *
     * Тело запроса:
     * <pre>
     *  {
            "data": {
                "id": -1755076569,
                "task_num": "11034131",
                "links": null,
                "parent": null,
                "title": "Новая задача 2",
                "status_id": null,
                "type_id": null,
                "description": null,
                "date_of_create": "2025-08-13 12:16:09",
                "date_of_planned_end": null,
                "date_of_end": null,
                "creator_user_id": "2",
                "implementer_user_id": "2",
                "collaborator_users_id": null,
                "observer_users_id": null,
                "checklist": [],
                "custom_fields": null,
                "expiration_notice_time": null,
                "expiration_notice_date": null,
                "is_archived": null,
                "autotask_identificator": null,
                "files": []
            }
        }
     * </pre>
     *
     * Ответ:
     * <pre>
     * {
            "response": {
                "success": true,
                "task": {
                    "id": 4368,
                    "task_num": "11034131",
                    "links": [],
                    "parent": 0,
                    "title": "Новая задача 2",
                    "status_id": null,
                    "type_id": null,
                    "description": null,
                    "date_of_create": "2025-08-13 12:16:09",
                    "date_of_planned_end": null,
                    "date_of_end": null,
                    "creator_user_id": 0,
                    "implementer_user_id": 0,
                    "collaborator_users_id": [],
                    "observer_users_id": [],
                    "checklist": [],
                    "custom_fields": null,
                    "expiration_notice_time": 300,
                    "expiration_notice_date": null,
                    "is_archived": 0,
                    "autotask_identificator": null,
                    "custom_fields_structure": {
                        "hello-world": {
                            "alias": "hello-world",
                            "maxlength": "",
                            "necessary": "",
                            "title": "Комментарий",
                            "type": "string",
                            "values": "",
                            "val": "",
                            "current_val": ""
                        }
                    },
                    "chatSummary": {
                        "totalMessages": "0",
                        "unreadMessages": "0"
                    },
                    "files": []
                },
                "view_scheme": []
            }
        }
     * </pre>
     */
    public function process($token, $data)
    {
        $task = $this->loadTask($data);

        $this->validateData($data, $task);
        $this->fillData($data, $task);

        if ($result = $task->checkData()) {
            if ($task['id'] < 0) {
                $result = $task->insert();
            } else {
                $result = $task->update();
            }
        }

        if (!$result) {
            throw new ApiException($task->getErrorsStr(), ApiException::ERROR_WRITE_ERROR);
        }

        Get::appendUserFields($task);
        Get::appendChatSummary($task);
        Get::appendCheckLists($task);
        Get::appendFiles($task);

        return [
            'response' => [
                'success' => true,
                'task' => Utils::extractOrm($task),
                'view_scheme' => Task::getTaskViewScheme(),
            ]
        ];
    }
}