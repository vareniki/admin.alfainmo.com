<?php
App::uses('Component', 'Controller');

class AlfaComponent extends Component
{

    /**
     *
     * @param
     *            $info
     * @return array
     */
    public static function getTypologyArray($object, $info)
    {
        $result = [];

        foreach ($info as $item) {
            $result[$item[$object]['id']] = $item[$object]['description'];
        }

        return $result;
    }

    /**
     *
     * @param
     *            $object
     * @param
     *            $callback
     * @param bool $cache
     * @return array|mixed
     */
    public function getTypologyInfo($object, $callback, $cache = true)
    {
        return self::getTypologyArray($object, $callback());
    }
}
