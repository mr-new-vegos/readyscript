<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Model\ExternalApi\Task;

use Crm\Config\File;
use Crm\Model\Links\Type\AbstractType;
use Crm\Model\Orm\CustomData;
use Crm\Model\Orm\Link;
use Crm\Model\Orm\Status;
use Crm\Model\Orm\Task;
use Crm\Model\Orm\UserLink;
use Crm\Model\TaskApi;
use ExternalApi\Model\AbstractMethods\AbstractGetList;
use ExternalApi\Model\Utils;
use RS\Config\UserFieldsManager;
use RS\Module\AbstractModel\EntityList;
use ExternalApi\Model\Exception as ApiException;
use RS\Orm\Request;
use Users\Model\Api;
use Users\Model\Orm\User;

/**
 * Возвращает список задач, доступных для чтения пользователю
 */
class GetList extends AbstractGetList
{
    /**
     * Возвращает объект выборки объектов
     *
     * @return EntityList
     */
    public function getDaoObject()
    {
        if (!isset($this->dao)) {
            $this->dao = new TaskApi();
            $this->dao->queryObj()->select = 'A.*';
        }
        return $this->dao;
    }


    /**
     * Устанавливает фильтр для выборки
     *
     * @param TaskApi $dao
     * @param array $filter
     *
     * @throws ApiException
     */
    public function setFilter($dao, $filter)
    {
        $dao->initRightsFilters();
        parent::setFilter($dao, $filter);
    }

    /**
     * Возвращает список объектов
     *
     * @param \RS\Module\AbstractModel\EntityList $dao
     * @param integer $page
     * @param integer $pageSize
     * @return array
     */
    public function getResultList($dao, $page, $pageSize)
    {
        $result = [];
        foreach ($dao->getList($page, $pageSize) as $task) {
            Get::appendChatSummary($task);
            Get::appendUserFields($task, false);
            $result[] = Utils::extractOrm($task);
        }
        return $result;
    }

    /**
     * Возвращает возможные ключи для фильтров
     *
     * @return [
     *   'поле' => [
     *       'title' => 'Описание поля. Если не указано, будет загружено описание из ORM Объекта'
     *       'type' => 'тип значения',
     *       'func' => 'постфикс для функции makeFilter в текущем классе, которая будет готовить фильтр, например eq',
     *       'values' => [возможное значение1, возможное значение2]
     *   ]
     * ]
     */
    public function getAllowableFilterKeys()
    {
        return [
            'query' => [
                'title' => t('Универсальный поиск по различным полям'),
                'type' => 'string',
                'func' => 'fullSearch'
            ],
            'filter_id' => [
                'title' => t('Поиск по сохраненному ранее набору фильтров'),
                'type' => 'integer',
                'func' => 'presetSearch'
            ],
            'status_id' => [
                'title' => t('ID статуса'),
                'func' => self::FILTER_TYPE_EQ,
                'type' => 'integer',
            ],
            'task_num' => [
                'title' => t('Номер задачи'),
                'func' => self::FILTER_TYPE_LIKE,
                'type' => 'integer',
            ],
            'creator_user_id' => [
                'title' => t('Создатель задачи (ID пользователя)'),
                'func' => self::FILTER_TYPE_EQ,
                'type' => 'integer',
            ],
            'implementer_user_id' => [
                'title' => t('Исполнитель задачи (ID пользователя)'),
                'func' => self::FILTER_TYPE_EQ,
                'type' => 'integer',
            ],
            'observer_users_id' => [
                'title' => t('Наблюдатель задачи (ID пользователя)'),
                'func' => self::FILTER_TYPE_EQ,
                'type' => 'integer',
            ],
            'is_my_task' => [
                'title' => t('Связанная со мной задача'),
                'func' => 'isMyTask',
                'type' => 'integer',
            ],
            'type_id' => [
                'title' => t('Тип задачи'),
                'func' => self::FILTER_TYPE_EQ,
                'type' => 'integer',
            ],
            'is_archived' => [
                'title' => t('Задача в архиве'),
                'func' => self::FILTER_TYPE_EQ,
                'type' => 'integer',
            ],
            'is_archived' => [
                'title' => t('Задача в архиве'),
                'func' => self::FILTER_TYPE_EQ,
                'type' => 'integer',
            ],
            'date_of_create' => [
                'title' => t('Дата создания (массив из ключей: from, to)'),
                'func' => 'dateRange',
                'type' => 'array',
            ],
            'date_of_planned_end' => [
                'title' => t('Запланированная дата завершения (массив из ключей: from, to)'),
                'func' => 'dateRange',
                'type' => 'array',
            ],
            'date_of_end' => [
                'title' => t('Фактическая дата завершения (массив из ключей: from, to)'),
                'func' => 'dateRange',
                'type' => 'array',
            ],
            'title' => [
                'title' => t('Название задачи'),
                'func' => self::FILTER_TYPE_LIKE,
                'type' => 'string',
            ],
            'title' => [
                'title' => t('Название задачи'),
                'func' => self::FILTER_TYPE_LIKE,
                'type' => 'string',
            ],
            'custom_fields' => [
                'title' => t('Произвольные поля (массив, где ключ - идентификатор поля, значение - значение поля)'),
                'func' => 'customSearch',
                'type' => 'array',
            ],
            'links' => [
                'title' => t('Поиск по связям (массив, где ключ - идентификатор связи, значение - массив значений полей)'),
                'func' => 'linkSearch',
                'type' => 'array',
            ]
        ];
    }

    /**
     * Поиск по связанным с пользователем задачам
     *
     * @param $key
     * @param $value
     * @param $filters
     * @param $filter_settings
     * @return array
     */
    protected function makeFilterIsMyTask($key, $value, $filters, $filter_settings)
    {
        if ($value) {
            $dao = $this->getDaoObject();
            $q = $dao->queryObj();
            $q->leftjoin(new UserLink(), "UL4.source_id = A.id AND UL4.source_type = '" . UserLink::SOURCE_TYPE_TASK .
                "' AND UL4.user_role IN ('" . UserLink::USER_ROLE_COLLABORATOR . "', '".UserLink::USER_ROLE_OBSERVER."')", 'UL4')
                ->groupby('A.id');

            $user_id = $this->token['user_id'];

            return [
                [
                    'A.creator_user_id' => $user_id,
                    '|A.implementer_user_id' => $user_id,
                    '|UL4.user_id' => $user_id
                ]
            ];
        }

        return [];
    }

    /**
     * Поиск по диапазонам дат
     *
     * @param string $key Ключ фильтра
     * @param array $value Значение фильтра
     * @param array $filters Все фильтры
     * @param array $filter_settings Все параметры фильтров
     * @return array
     */
    protected function makeFilterDateRange($key, $value, $filters, $filter_settings)
    {
        $dao = $this->getDaoObject();
        $q = $dao->queryObj();

        if (!empty($value['from'])) {
            $q->where($key." >= '#date'", [
                'date' => $value['from']
            ]);
        }

        if (!empty($value['to'])) {
            $q->where($key." <= '#date'", [
                'date' => $value['to']
            ]);
        }

        return [];
    }

    /**
     * Метод-заглушка. filter_id обрабатывается в методе makeFilter
     *
     * @return array
     */
    protected function makeFilterPresetSearch($key, $value, $filters, $filter_settings)
    {
        return [];
    }

    /**
     * Поиск по произвольным полям
     *
     * @param string $key Ключ фильтра
     * @param array $value Значение фильтра
     * @param array $filters Все фильтры
     * @param array $filter_settings Все параметры фильтров
     *
     * @return array
     */
    protected function makeFilterCustomSearch($key, $value, $filters, $filter_settings)
    {
        $config = File::config();
        $values = $this->cleanEmptyValues($value);
        $structure = $config->getTaskUserFieldsManager()->getStructure();

        $q = Request::make()
            ->select('object_id')
            ->from(new CustomData())
            ->where(['object_type_alias' => 'crm-task']);

        $ids_matrix = [];
        foreach($values as $key => $value) {
            $query = clone $q;

            //Получаем только первые 100 символов, так как поисковый индекс строится по первым 100 символам.
            $value = mb_substr($value, 0, CustomData::MAX_STRING_INDEX_LENGTH);

            if (isset($structure[$key])) {
                //Неточный поиск по строкам
                if ($structure[$key]['type'] == UserFieldsManager::TYPE_STRING
                    || $structure[$key]['type'] == UserFieldsManager::TYPE_TEXT) {

                    $query->where("(`value_string` like '%#string%' AND `field`='#key')", [
                        'string' => $value,
                        'key' => $key
                    ]);
                }

                //Точный поиск по списковому значению
                elseif ($structure[$key]['type'] == UserFieldsManager::TYPE_LIST) {
                    $query->where("(`value_string` = '#string' AND `field`='#key')", [
                        'string' => $value,
                        'key' => $key
                    ]);
                }

                //Точный поиск по полю да/нет
                elseif ($structure[$key]['type'] == UserFieldsManager::TYPE_BOOL) {
                    $query->where("(`value_float` = '#float' AND `field`='#key')", [
                        'float' => (integer)$value,
                        'key' => $key
                    ]);
                }
            }

            $ids_matrix[] = $query->exec()->fetchSelected(null, 'object_id');
        }

        if (count($ids_matrix) > 1) {
            //Находим пересечение всех найденных ID
            $ids = array_values(call_user_func_array("array_intersect", $ids_matrix));
        }
        elseif (count($ids_matrix) == 1) {
            $ids = $ids_matrix[0];
        } else {
            $ids = [];
        }

        if (!$ids) {
            $ids = [0]; //Если ничего не найдено добавим невыполнимое условие
        }

        return [
            'A.id:in' => implode(',', $ids)
        ];
    }

    /**
     * Убирает не выбранные значения из values
     *
     * @return array
     */
    function cleanEmptyValues($values)
    {
        $result = [];
        foreach($values as $key => $value) {
            if ($value !== '') {
                $result[$key] = $value;
            }
        }
        return $result;
    }

    /**
     * Поиск по связям
     *
     * @param string $key Ключ фильтра
     * @param array $value Значение фильтра
     * @param array $filters Все фильтры
     * @param array $filter_settings Все параметры фильтров
     *
     * @return array
     */
    protected function makeFilterLinkSearch($key, $value, $filters, $filter_settings)
    {
        $q = Request::make()
            ->select('source_id')
            ->from(new Link())
            ->where([
                'source_type' => Task::getLinkSourceType()
            ]);

        $q->openWGroup();
        foreach($value as $link_type_id => $fields) {
            $link_id = AbstractType::makeById($link_type_id)->getLinkIdByTabFormObject($fields);

            $q->where("(`link_type` = '#link_type' AND `link_id` = '#link_id')", [
                'link_type' => $link_type_id,
                'link_id' => $link_id
            ], 'OR');
        }
        $q->closeWGroup();
        $ids = $q->exec()->fetchSelected(null, 'source_id');

        if (!$ids) {
            $ids = [0]; //Если ничего не найдено добавим невыполнимое условие
        }

        return [
            'A.id:in' => implode(',', $ids)
        ];
    }

    /**
     * Поиск по номеру, сути, пользователям задачи
     *
     * @param string $key Ключ фильтра
     * @param array $value Значение фильтра
     * @param array $filters Все фильтры
     * @param array $filter_settings Все параметры фильтров
     *
     * @return array
     */
    protected function makeFilterFullSearch($key, $value, $filters, $filter_settings)
    {
        //Ищем user_id с таким же именем, e_mail
        $user_ids = Request::make()
            ->select('id')
            ->from(new User())
            ->where("name like '%#term%' OR surname like '%#term%' OR e_mail like '%#term%'", [
                'term' => $value
            ])
            ->exec()
            ->fetchSelected(null, 'id');

        $dao = $this->getDaoObject();
        $q = $dao->queryObj();
        $q->select('A.*');
        $q->where("A.task_num like '%#term%' OR A.title like '%#term%'", [
            'term' => $value
        ]);

        if ($user_ids) {
            $user_ids_string = implode(',', $user_ids);
            $q->leftjoin(new UserLink(), "UL.source_id = A.id AND UL.source_type = '" . UserLink::SOURCE_TYPE_TASK .
                "' AND UL.user_role IN ('" . UserLink::USER_ROLE_COLLABORATOR . "', '".UserLink::USER_ROLE_OBSERVER."')", 'UL');

            $q->where("UL.creator_user_id IN (".$user_ids_string.") OR UL.user_id IN (".$user_ids_string.")",null, 'OR');
        }

        $q->groupby('A.id');
        return [];
    }

    /**
     * Возвращает возможные значения для сортировки
     *
     * @return array
     */
    public function getAllowableOrderValues()
    {
        return ['sortn', 'date_of_update desc', 'dateof', 'dateof desc'];
    }

    /**
     * Возвращает общее количество результатов с учетом всех фильтров
     *
     * @param $dao
     * @return integer
     */
    public function getResultCount($dao)
    {
        $q = clone $dao->queryObj();
        $q->limit(null)
            ->groupby(null)
            ->orderby(null)
            ->select = 'COUNT(DISTINCT '.$this->dao->defAlias().'.'.$this->dao->getIdField().') as cnt';

        return $q->exec()->getOneField('cnt', 0);
    }

    /**
     * Возвращает список задач доступных для чтения пользователю
     *
     * @param string $token Авторизационный токен
     * @param array $filter Фильтр, поддерживает в ключах поля: #filters-info
     * @param string $sort Сортировка по полю, поддерживает значения: #sort-info
     * @param string $page Текущий номер страницы
     * @param string $pageSize Размер элементов в порции
     * @param array $sections Секции с дополнительными сведениями, которые должны быть включены в ответ. Возможные значения:
     * <b>users</b> - расширенная информация о пользователях, которые присутствуют у выводимых заказов
     * <b>statuses</b> - расширенная информация о статусах, которые присутствуют у выводимых заказов
     *
     * @return array Возвращает список объектов задач, статусов, пользователей
     *
     * @example GET /api/methods/task.getList?token=311211047ab5474dd67ef88345313a6e479bf616&filter[date_of_create][to]=2025-04-01
     *
     * Ответ:
     * <pre>
     * {
            "response": {
                "summary": {
                    "page": "1",
                    "pageSize": "1",
                    "total": "4041"
                },
                "list": [
                    {
                        "id": "4202",
                        "task_num": "58016737",
                        "links": null,
                        "parent": "0",
                        "title": "Позвонить клиенту  по заказу 600716, уточнить данные",
                        "status_id": "7",
                        "type_id": "0",
                        "description": "Описание задачи!",
                        "date_of_create": "2024-12-17 11:54:19",
                        "date_of_planned_end": "2024-12-17 13:54:19",
                        "date_of_end": "2025-08-04 16:23:10",
                        "creator_user_id": "34",
                        "implementer_user_id": "6",
                        "collaborator_users_id": [
                            "1"
                        ],
                        "observer_users_id": [
                            "2"
                        ],
                        "custom_fields": {
                            "hello-world": ""
                        },
                        "expiration_notice_time": "300",
                        "expiration_notice_date": null,
                        "is_archived": "0",
                        "autotask_identificator": null,
                        "chatSummary": {
                            "totalMessages": "0",
                            "unreadMessages": "0"
                        },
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
                        }
                    }
                ],
                "user": {
                    "1": {
                        "id": "1",
                        "name": "Супервизор",
                        "surname": "Петров",
                        "midname": "-",
                        "e_mail": "supervisor@example.com",
                        "login": "supervisor@example.com",
                        "phone": "+70000000000",
                        "sex": "",
                        "subscribe_on": "0",
                        "is_enable_two_factor": "0",
                        "creator_app_id": "",
                        "is_company": "1",
                        "company": "ООО &quot;Инстамарт Сервис&quot;",
                        "company_inn": "1234567890",
                        "data": {
                            "test2": "123"
                        },
                        "user_cost": {
                            "4": "0",
                            "1": "0"
                        },
                        "push_lock": null,
                        "passport": "",
                        "company_kpp": "",
                        "company_ogrn": "",
                        "company_v_lice": "",
                        "company_deistvuet": "",
                        "company_bank": "",
                        "company_bank_bik": "",
                        "company_bank_ks": "",
                        "company_rs": "",
                        "company_address": "",
                        "company_post_address": "",
                        "company_director_post": "",
                        "company_director_fio": "",
                        "manager_user_id": "0",
                        "basket_min_limit": "0.00",
                        "source_id": "-1",
                        "date_arrive": null,
                        "yandex_user_id": null
                    },
                    "2": {
                        "id": "2",
                        "name": "Артем",
                        "surname": "Иванов",
                        "midname": "Петрович",
                        "e_mail": "demo@example.com",
                        "login": "demo@example.com",
                        "phone": "+79280000001",
                        "sex": "",
                        "subscribe_on": "0",
                        "is_enable_two_factor": "0",
                        "creator_app_id": "",
                        "is_company": "1",
                        "company": "ООО Ромашка",
                        "company_inn": "1234567890",
                        "data": {
                            "test2": "123123"
                        },
                        "user_cost": {
                            "4": "0",
                            "1": "0"
                        },
                        "push_lock": null,
                        "passport": "серия 03 06, номер 123456, выдан УВД Западного округа г. Краснодар, 04.03.2006",
                        "company_kpp": "0987654321",
                        "company_ogrn": "1234567890",
                        "company_v_lice": "директора Сидорова Семена Петровича",
                        "company_deistvuet": "устава",
                        "company_bank": "ОАО УРАЛБАНК",
                        "company_bank_bik": "1234567890",
                        "company_bank_ks": "10293847560192837465",
                        "company_rs": "19283746510293847560",
                        "company_address": "350089, г. Краснодар, ул. Чекистов, 12",
                        "company_post_address": "350089, г. Краснодар, ул. Чекистов, 15",
                        "company_director_post": "директор",
                        "company_director_fio": "Сидоров С.П.",
                        "manager_user_id": "0",
                        "basket_min_limit": "0.00",
                        "source_id": "-1",
                        "date_arrive": null,
                        "yandex_user_id": ""
                    },
                    "6": {
                        "id": "6",
                        "name": "Семен",
                        "surname": "Иванов",
                        "midname": "Петрович",
                        "e_mail": "test@test.ru",
                        "login": "test8",
                        "phone": "+70230000000",
                        "sex": "",
                        "subscribe_on": "0",
                        "is_enable_two_factor": "0",
                        "creator_app_id": "",
                        "is_company": "0",
                        "company": "",
                        "company_inn": "",
                        "data": {
                            "test2": "3223"
                        },
                        "user_cost": {
                            "4": "0",
                            "1": "6"
                        },
                        "push_lock": null,
                        "passport": "",
                        "company_kpp": "",
                        "company_ogrn": "",
                        "company_v_lice": "",
                        "company_deistvuet": "",
                        "company_bank": "",
                        "company_bank_bik": "",
                        "company_bank_ks": "",
                        "company_rs": "",
                        "company_address": "",
                        "company_post_address": "",
                        "company_director_post": "",
                        "company_director_fio": "",
                        "manager_user_id": "0",
                        "basket_min_limit": "0.00",
                        "source_id": "-1",
                        "date_arrive": null,
                        "yandex_user_id": ""
                    },
                    "34": {
                        "id": "34",
                        "name": "asd",
                        "surname": "asd",
                        "midname": "asd",
                        "e_mail": "asdas@asdsad.ru",
                        "login": "asdas@asdsad.ru",
                        "phone": "1231231",
                        "sex": "",
                        "subscribe_on": "0",
                        "is_enable_two_factor": "0",
                        "creator_app_id": "",
                        "is_company": "0",
                        "company": "",
                        "company_inn": "",
                        "data": {
                            "deliverytime": "до 12:00"
                        },
                        "user_cost": {
                            "4": "0",
                            "1": "0"
                        },
                        "push_lock": null,
                        "passport": "",
                        "company_kpp": "",
                        "company_ogrn": "",
                        "company_v_lice": "",
                        "company_deistvuet": "",
                        "company_bank": "",
                        "company_bank_bik": "",
                        "company_bank_ks": "",
                        "company_rs": "",
                        "company_address": "",
                        "company_post_address": "",
                        "company_director_post": "",
                        "company_director_fio": "",
                        "manager_user_id": "0",
                        "basket_min_limit": null,
                        "source_id": "12",
                        "date_arrive": "2018-04-24 23:33:33",
                        "yandex_user_id": null
                    }
                },
                "status": {
                    "5": {
                        "id": "5",
                        "object_type_alias": "crm-task",
                        "title": "Новая",
                        "alias": "new",
                        "color": "#cc4b83"
                    },
                    "8": {
                        "id": "8",
                        "object_type_alias": "crm-task",
                        "title": "Сделать",
                        "alias": "todo",
                        "color": "#edaf3b"
                    },
                    "6": {
                        "id": "6",
                        "object_type_alias": "crm-task",
                        "title": "В работе",
                        "alias": "in-work",
                        "color": "#d1cd5a"
                    },
                    "9": {
                        "id": "9",
                        "object_type_alias": "crm-task",
                        "title": "На проверке",
                        "alias": "review",
                        "color": "#6fb3f2"
                    },
                    "7": {
                        "id": "7",
                        "object_type_alias": "crm-task",
                        "title": "Выполнена",
                        "alias": "complete",
                        "color": "#28c950"
                    }
                }
            }
        }
     * </pre>
     */
    public function process($token,
                            $filter = [],
                            $sort = 'date_of_update desc',
                            $page = "1",
                            $pageSize = "20",
                            $sections = ['user', 'status', 'user_fields_structure'])
    {
        $response = parent::process($token, $filter, $sort, $page, $pageSize);

        $users_ids = [];

        if (isset($response['response']['list'])) {
            foreach($response['response']['list'] as $task) {
                $users_ids[$task['creator_user_id']] = $task['creator_user_id'];
                $users_ids[$task['implementer_user_id']] = $task['implementer_user_id'];
                $users_ids += array_combine($task['observer_users_id'], $task['observer_users_id']);
                $users_ids += array_combine($task['collaborator_users_id'], $task['collaborator_users_id']);
            }
        }
        unset($users_ids[0]);

        //Добавляем пользователей, которые присутствуют в выборке
        if (in_array('user', $sections)) {
            $users = [];
            if ($users_ids) {
                $user_api = new Api();
                $user_api->setFilter('id', $users_ids, 'in');
                $users = $user_api->getAssocList('id');
            }
            $response['response']['user'] = Utils::extractOrmList($users, 'id');
        }

        //Добавляем все статусы
        if (in_array('status', $sections)) {
            $statuses = Status::getStatusesByObjectType('crm-task');
            $response['response']['status'] = Utils::extractOrmList($statuses, 'id');
        }

        //Добавляем структуру пользовательских полей
        if (in_array('user_fields_structure', $sections)) {
            $config = File::config();
            $field_manager = $config->getTaskUserFieldsManager();
            $response['response']['user_fields_structure'] = $field_manager->getStructure();
        }

        return $response;
    }
}