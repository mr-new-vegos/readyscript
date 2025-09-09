<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Model\ExternalApi\Task;

use Crm\Config\File;
use Crm\Model\CheckListGroupApi;
use Crm\Model\Orm\Task;
use ExternalApi\Model\AbstractMethods\AbstractGet;
use ExternalApi\Model\Utils;
use RS\Exception;
use RS\Helper\Tools as HelperTools;
use RS\Orm\Type;

/**
 * Возвращает полную информацию об одной задаче
 */
class Get extends AbstractGet
{

    /**
     * Возвращает какой объект нужно загружать
     *
     * @return \RS\Orm\AbstractObject
     */
    public function getOrmObject()
    {
        return new Task();
    }


    /**
     * Подготавливает объект ($this->object) после его загрузки и перед отдачей
     *
     * @return void
     */
    protected function prepareObject()
    {
        self::appendCheckLists($this->object);
        self::appendUserFields($this->object);
        self::appendChatSummary($this->object);
        self::appendFiles($this->object);
    }

    /**
     * Добавляет информацию о чек-листах
     *
     * @param Task $task
     * @return Task
     */
    public static function appendCheckLists($task)
    {
        if (!$task['__checklist']->isVisible('app')) {
            $task['__checklist']->setVisible(true, 'app');
        }
        $task['checklist'] = CheckListGroupApi::getFullChecklistByTaskId($task['id']);
    }

    /**
     * Добавляет информацию о дополнительных полях и их значениях
     *
     * @param Task $task
     * @param bool $with_structure Если true, то будет добавлены настройки структуры пользовательских полей к результату
     * @return Task
     */
    public static function appendUserFields($task, $with_structure = true)
    {
        if (!($task['__custom_fields'] instanceof Type\MixedType)) {
            $task->getPropertyIterator()->append([
                'custom_fields' => (new Type\MixedType())
                    ->setVisible(true, 'app'),
            ]);
        }

        if (!$task['__custom_fields_structure']->isVisible('app') && $with_structure) {
            $task->getPropertyIterator()->append([
                'custom_fields_structure' => (new Type\MixedType())
                    ->setVisible(true, 'app')
            ]);
        }

        if ($with_structure) {
            $config = File::config();
            $field_manager = $config->getTaskUserFieldsManager();
            $task['custom_fields_structure'] = $field_manager->getStructure();
        }
    }

    /**
     * Добавляет информацию о суммарном количестве сообщений в чате, а также количестве новых сообщений
     *
     * @param Task $task
     * @return Task
     */
    public static function appendChatSummary($task)
    {
        if (!$task['__chatSummary']->isVisible('app')) {
            $task->getPropertyIterator()->append([
                'chatSummary' => (new Type\MixedType())
                    ->setVisible(true, 'app'),
            ]);
        }

        $task['chatSummary'] = [
            'totalMessages' => $task->getTotalChatMessagesCount(),
            'unreadMessages' => $task->getUnreadChatMessagesCount(),
        ];
    }

    /**
     * Добавляет информацию о связанных файлах
     *
     * @param Task $task
     * @return Task
     */
    public static function appendFiles($task)
    {
        if (!$task['__files']->isVisible('app')) {
            $task->getPropertyIterator()->append([
                'files' => (new Type\MixedType())
                    ->setVisible(true, 'app'),
            ]);
        }

        $files = [];
        foreach($task->getFiles() as $file) {
            try {
                $access_text = $file->getLinkType()->getAccessTypes()[$file['access']] ?? '';
                $access_text = is_array($access_text) ? $access_text['title'] : $access_text;
            } catch (Exception $e) {
                $access_text = '';
            }

            $files[] = [
                'uniq' => $file['uniq'],
                'title' => $file['name'],
                'size' => $file['size'],
                'description' => $file['description'],
                'link'  => $file->getUrl(true),
                'access' => $file['access'],
                'access_text' => $access_text,
            ];
        }
        $task['files'] = $files;
    }

    /**
     * Возвращает полную информацию по одной задаче
     *
     * @param string $token Авторизационный токен
     * @param integer $task_id ID задачи
     * @return array
     * @example GET /api/methods/task.get?token=311211047ab5474dd67ef88345313a6e479bf616&task_id=4366
     *
     * Ответ:
     * <pre>
     *     {
            "response": {
                "task": {
                    "id": "4366",
                    "task_num": "98881102",
                    "links": null,
                    "parent": "0",
                    "title": "Выставить на витрину товары",
                    "status_id": "8",
                    "type_id": "0",
                    "description": "",
                    "date_of_create": "2025-08-04 17:14:47",
                    "date_of_planned_end": null,
                    "date_of_end": null,
                    "creator_user_id": "0",
                    "implementer_user_id": "0",
                    "collaborator_users_id": [],
                    "observer_users_id": [
                        "2"
                    ],
                    "checklist": {
                        "mdx6zmzmi2d1ia9x": {
                            "title": "Товары",
                            "items": {
                                "mdx6zu8ub8lepl2r": {
                                    "title": "Неокуб Альфа 216 NC-216 (602-060-303-0500)",
                                    "is_done": "1",
                                    "entity_type": "product",
                                    "entity_id": "78599"
                                },
                                "mdx6zv3wro1ukcsy": {
                                    "title": "Мячик-антистресс 31 ВЕК Каомару CT-24 (10-401-020-303-0100)",
                                    "is_done": "1",
                                    "entity_type": "product",
                                    "entity_id": "78598"
                                },
                                "mdx6zybnp3q7um14": {
                                    "title": "IconBIT Callisto 100 NT-1501T (10-000-090-303-0900)",
                                    "is_done": "0",
                                    "entity_type": "product",
                                    "entity_id": "78537"
                                }
                            }
                        }
                    },
                    "custom_fields": {
                        "hello-world": "123"
                    },
                    "expiration_notice_time": "300",
                    "expiration_notice_date": null,
                    "is_archived": "0",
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
                        "totalMessages": "5",
                        "unreadMessages": "0"
                    },
                    "files": [
                        {
                            "uniq": "3308d7f1d1a946d86fbb68e8d8a2d5fd",
                            "title": "Акт (2).pdf",
                            "size": "315116",
                            "description": null,
                            "link": "https://full.readyscript.local/download-file/akt-2.pdf",
                            "access": "hidden",
                            "access_text": ""
                        }
                    ]
                }
            }
        }
     * </pre>
     */
    public function process($token, $task_id)
    {
        if ($task_id == 0) {
            //Возвращаем шаблон новой задачи
            $this->object = new Task();

            $this->object['task_num'] = HelperTools::generatePassword(8, range('0', '9'));
            $this->object['creator_user_id'] = $this->token['user_id'];
            $this->object['implementer_user_id'] = $this->token['user_id'];
            $this->object['date_of_create'] = date('Y-m-d H:i:s');
            $this->object->setTemporaryId();
            $this->prepareObject();

            return [
                'response' => [
                    $this->getObjectSectionName() => Utils::extractOrm($this->object)
                ]
            ];
        }

        //Возвращаем данные существующей задачи
        return parent::process($token, $task_id);
    }
}