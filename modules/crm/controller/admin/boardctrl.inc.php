<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Controller\Admin;

use Crm\Config\ModuleRights;
use Crm\Model\ArchiveApi;
use Crm\Model\BoardApi;
use Crm\Model\Orm\Status;
use Crm\Model\Orm\Task;
use Crm\Model\View\Manager as ViewManager;
use RS\Application\Auth;
use RS\Config\Loader;
use RS\Controller\Admin\Front;
use RS\Controller\Admin\Helper\CrudCollection;
use RS\Helper\Paginator;
use RS\Html\Toolbar;
use \RS\Html\Toolbar\Button as ToolbarButton;

/**
 * Контроллер Kanban-доски
 */
class BoardCtrl extends Front
{
    const
        PAGE_SIZE = 30;

    public
        $object_types,
        $sort_types,
        $current_object_type,
        $current_sort_type,
        $current_object,
        $filters,
        $term,
        $current_filter,
        $show_archived,
        $show_completing;

    function init()
    {
        $this->object_types = BoardApi::getAllBoardItems();
        $this->sort_types = BoardApi::getAllSortTypes();

        $this->current_object_type = $this->url->convert(
            $this->url->request('type', TYPE_STRING, 'crm-task'),
            array_keys($this->object_types));

        $cookie_sort_type = $this->url->cookie('board_sort_type', TYPE_STRING, 'board_sortn');
        $this->current_sort_type = $this->url->convert(
            $this->url->request('sort_type', TYPE_STRING, $cookie_sort_type),
            array_keys($this->sort_types)
        );
        $this->app->headers->addCookie('board_sort_type', $this->current_sort_type, time() + 60*60*24*365, '/');

        $this->current_object = BoardApi::makeBoardItemByObjectType($this->current_object_type);

        $this->filters = $this->current_object->getFilters();
        $cookie_filters = json_decode($this->url->cookie('board_filters', TYPE_STRING, '', null), true) ?: [];

        $cookie_hide_archived = $this->url->cookie('board_show_archived', TYPE_STRING, '0');
        $cookie_show_completing = $this->url->cookie('board_show_completing', TYPE_STRING, '0');
        $this->show_archived = $this->url->request('show_archived', TYPE_BOOLEAN, $cookie_hide_archived);
        $this->show_completing = $this->url->request('show_completing', TYPE_BOOLEAN, $cookie_show_completing);
        $this->app->headers->addCookie('board_show_archived', $this->show_archived, time() + 60*60*24*365, '/');
        $this->app->headers->addCookie('board_show_completing', $this->show_completing, time() + 60*60*24*365, '/');

        $this->current_filter = $this->url->request('filter', TYPE_ARRAY, $cookie_filters);
        $this->term = $this->url->request('term', TYPE_STRING, null);
        $this->current_filter += $this->current_object->getDefaultFilterValues();
        $this->app->headers->addCookie('board_filters', json_encode($this->current_filter, JSON_UNESCAPED_UNICODE), time() + 60*60*24*365*10);
        $this->view->assign([
            'current_object_type' => $this->current_object_type,
            'current_object' => $this->current_object,
            'objects_types' => $this->object_types,
            'filters' => $this->filters,
            'current_filter' => $this->current_filter,
            'sort_types' => $this->sort_types,
            'current_sort_type' => $this->current_sort_type,
            'show_archived' => $this->show_archived,
            'show_completing' => $this->show_completing,
        ]);
    }

    /**
     * Список объектов
     *
     * @return \RS\Controller\Result\Standard
     */
    function actionIndex()
    {
        $helper = new CrudCollection($this);

        $statuses = Status::getStatusesByObjectType($this->current_object_type);
        $config = Loader::byModule($this);
        $complete_statuses = $config['complete_task_statuses'] ?: [];
        $cancel_statuses   = $config['cancel_task_statuses'] ?: [];
        $final_statuses    = array_merge($complete_statuses, $cancel_statuses);

        $drop_statuses = [];

        if ($config['hide_complete_statuses'] && $final_statuses && !$this->show_completing) {
            foreach ($final_statuses as $status_id) {
                if (isset($statuses[$status_id])) {
                    $drop_statuses[] = $statuses[$status_id];
                }
            }
            $statuses = array_filter($statuses, function($status) use ($final_statuses) {
                return !in_array($status['id'], $final_statuses);
            });
        }

        $top_toolbar = new Toolbar\Element();

        $top_toolbar->setItems($this->current_object->getButtons($this->current_filter));
        $top_toolbar->addItem(new ToolbarButton\ModuleConfig(
            $this->router->getAdminUrl('edit', [
                'mod' => $this->mod_name
            ], 'modcontrol-control')), 'moduleconfig');

        $helper->setTopToolbar($top_toolbar);

        $helper->setTopTitle(t('Kanban доска'));
        $helper->setTopHelp(t('Доска позволяет анализировать, корректировать состояние ваших задач, сделок в разрезе различных статусов. Задачи на доске можно выстраивать по приоритету'));
        $helper->viewAsAny();

        $items_html = [];
        foreach($statuses as $status) {
            $items_html[$status['id']] = $this->actionAjaxGetElements($status['id'], 1)->getHtml();
        }

        $this->view->assign([
            'statuses' => $statuses,
            'items_html' => $items_html,
            'config' => $config,
            'show_finished' => $this->show_completing,
            'show_archived' => $this->show_archived,
            'drop_statuses' => $drop_statuses
        ]);

        $helper->setForm($this->view->fetch('%crm%/admin/board/board.tpl'));

        return $this->result->setTemplate( $helper->getTemplate() );
    }

    /**
     * Устанавливает прочитанными все задачи по статусу
     */
    public function actionAjaxMarkAllRead()
    {
        $status_id = $this->url->request('status_id', TYPE_INTEGER);

        $task = new Task();
        ViewManager::obj()
            ->markAllAsViewed(trim(str_replace('crm-', '', $task->getShortAlias())), $status_id);

        return $this->result->setSuccess(true);
    }

    /**
     * Возвращает одну страницу элементов по типу объекта и статусу
     */
    function actionAjaxGetElements($status_id = null, $page = null)
    {
        if ($access_error = \RS\AccessControl\Rights::CheckRightError($this, ModuleRights::TASK_READ)) {
            return $this->result->setSuccess(false)->addEMessage($access_error);
        }

        if ($status_id === null) {
            $status_id = $this->url->get('status_id', TYPE_INTEGER);
        }

        if ($page === null) {
            $page = $this->url->get('page', TYPE_INTEGER, 1);
        }

        $api = $this->current_object->getApiWithFilters($status_id, $this->current_filter);

        if ($this->term) {
            $api->setFilter([
                '&' => [
                    'task_num:%like%' => $this->term,
                    '|title:%like%' => $this->term,
                    '|description:%like%' => $this->term,
                ],
            ]);
            $this->view->assign('term', $this->term);
        }

        $paginator = new Paginator($page, $api->getListCount(), self::PAGE_SIZE);
        if (!$this->show_archived && $this->current_object_type == 'crm-task') {
            $api->excludeHiddenItems();
        }
        $items = $api->getList($page, self::PAGE_SIZE, $this->current_sort_type);

        $this->view->assign([
            'items' => $items,
            'paginator' => $paginator,
            'status_id' => $status_id,
            'show_archived' => $this->show_archived,
        ]);

        return $this->result->setTemplate('%crm%/admin/board/items.tpl');
    }

    /**
     * Сортирует элементы
     */
    function actionAjaxSortElement()
    {
        if ($access_error = \RS\AccessControl\Rights::CheckRightError($this, ModuleRights::TASK_UPDATE)) {
            return $this->result->setSuccess(false)->addEMessage($access_error);
        }

        $new_status_id = $this->url->get('status_id', TYPE_INTEGER);
        $from = $this->url->get('from', TYPE_INTEGER);
        $to = $this->url->get('to', TYPE_INTEGER);
        $direction = $this->url->get('direction', TYPE_STRING);

        $items_api = $this->current_object->getApi();
        $board_api = new BoardApi();
        if ($board_api->moveItem($items_api, $from, $to, $direction, $new_status_id)) {
            return $this->result->setSuccess(true);
        }

        return $this->result->setSuccess(false)->addEMessage(t('Не удалось переместить элемент'));
    }

    /**
     * Архивирует задачу
     */
    public function actionAjaxArchiveTask()
    {
        $type        = $this->url->request('type', TYPE_STRING, 'task');
        $entity_id = $this->url->request('entity_id', TYPE_INTEGER);
        $is_hidden = $this->url->request('is_hidden', TYPE_INTEGER, 1);

        $user = Auth::getCurrentUser();
        $user_id = $user ? $user['id'] : 0;

        try {
            $task = new Task($entity_id);
            if (!$task['id']) {
                return $this->result->setSuccess(false)->addEMessage(t('Задача не найдена'));
            }

            ArchiveApi::setHidden($type, $entity_id, $user_id, $is_hidden);

            return $this->result
                ->setSuccess(true)
                ->addMessage(
                    $is_hidden
                        ? t('Задача скрыта')
                        : t('Задача удалена из скрытых')
                );
        } catch (\Exception $e) {
            return $this->result
                ->setSuccess(false)
                ->addEMessage(t('Ошибка при изменении состояния скрытия: %0', [$e->getMessage()]));
        }
    }

    /**
     * Изменяет статус задачи
     */
    public function actionAjaxChangeTaskStatus()
    {
        $entity_id = $this->url->request('entity_id', TYPE_INTEGER);
        $new_status_id = $this->url->request('new_status_id', TYPE_INTEGER);

        try {
            $task = new Task($entity_id);
            if (!$task['id']) {
                return $this->result->setSuccess(false)->addEMessage(t('Задача не найдена'));
            }

            if (!$new_status_id) {
                return $this->result->setSuccess(false)->addEMessage(t('Не передан статус'));
            }

            $task->status_id = $new_status_id;
            $task->update();

            return $this->result
                ->setSuccess(true)
                ->addMessage(t('Статус задачи изменён'));
        } catch (\Exception $e) {
            return $this->result
                ->setSuccess(false)
                ->addEMessage(t('Ошибка при смене статуса: %0', [$e->getMessage()]));
        }
    }

    /**
     * Удаляет задачу
     */
    public function actionAjaxDeleteTask()
    {
        $entity_id = $this->url->request('entity_id', TYPE_INTEGER);

        try {
            $task = new Task($entity_id);
            if (!$task['id']) {
                return $this->result->setSuccess(false)->addEMessage(t('Задача не найдена'));
            }

            $task->delete();

            return $this->result->setSuccess(true)->addMessage(t('Задача удалена'));
        } catch (\Exception $e) {
            return $this->result->setSuccess(false)->addEMessage(t('Ошибка при удалении: %0', [$e->getMessage()]));
        }
    }
}