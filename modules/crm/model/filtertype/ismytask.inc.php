<?php
/**
* ReadyScript (http://readyscript.ru)
*
* @copyright Copyright (c) ReadyScript lab. (http://readyscript.ru)
* @license http://readyscript.ru/licenseAgreement/
*/
namespace Crm\Model\FilterType;

use Crm\Model\Orm\UserLink;
use RS\Application\Auth;
use RS\Html\Filter\Type\Select;
use RS\Orm\Request;

/**
 * Класс обеспечивающий работу фильтра "Связанная со мной задача"
 */
class IsMyTask extends Select
{
    private $source_type;

    function __construct($title, $source_type, $options = [])
    {
        $this->source_type = $source_type;
        $list = [
            '' => t('Не важно'),
            '1' => t('Да'),
        ];
        parent::__construct('is_my_task', $title, $list, $options);
    }

    /**
     * Модифицирует запрос для реализации фильтра. Можно использовать, когда для
     * фильтрации нужно подключать дополнительные таблицы
     *
     * @param Request $q
     * @return false|mixed|Request
     */
    function modificateQuery(Request $q)
    {
        if ($this->getValue() == 1) {
            $q->leftjoin(new UserLink(), "UL4.source_id = A.id AND UL4.source_type = '" . $this->source_type .
                "' AND UL4.user_role IN ('" . UserLink::USER_ROLE_COLLABORATOR . "', '".UserLink::USER_ROLE_OBSERVER."')", 'UL4')
                ->groupby('A.id');
        }
        return parent::modificateQuery($q);
    }

    /**
     * Сравнивает используя равенство
     *
     * @param string $compare метод сравнения
     */
    public function where_eq($compare = '=')
    {
        $user_id = Auth::getCurrentUser()->id;
        if ($user_id > 0) {
            return "(A.creator_user_id = '{$user_id}' OR A.implementer_user_id = '{$user_id}' OR UL4.user_id = '{$user_id}')";
        }
        return '';
    }
}