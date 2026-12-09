<?php namespace ss\components\mce\cp\controllers;

class Main extends \Controller
{
    private $pivot;

    private $pivotXPack;

    private $pivotData;

    public function __create()
    {
        if ($this->pivot = $this->unpackModel('pivot')) {
            $this->instance_($this->pivot->cat_id);

            $this->pivotXPack = xpack_model($this->pivot);
            $this->pivotData = _j($this->pivot->data);
        } else {
            $this->lock();
        }
    }

    public function pivotData($path = false)
    {
        return ap($this->pivotData, $path);
    }

    public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    public function view()
    {
        $v = $this->v('|');

        $pivot = $this->pivot;

        $fields = handlers()->render('modules/ss-components-mce/cp-form:');

        $v->assign([
                       'FORM' => $this->c('\ss\components\cpForm~:view|' . $this->_nodeId() . '/' . $pivot->id, [
                           'pivot'          => $pivot,
                           'fields'         => $fields,
                           'trigger_events' => true
                       ])
                   ]);

        $this->css();

        return $v;
    }
}
