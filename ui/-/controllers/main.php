<?php namespace ss\components\mce\ui\controllers;

class Main extends \Controller
{
    private $pivot;

    private $pivotXPack;

    private $pivotData;

    public function __create()
    {
        if ($this->pivot = $this->unpackModel('pivot')) {
            $this->instance_($this->pivot->id);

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

        $ss = ss();

        $pivot = $this->pivot;
        $pivotXPack = $this->pivotXPack;

        $globalEditable = $ss->globalEditable();
        $catEditable = $ss->cats->isEditable($pivot->cat);

        $mce = \ss\components\mce\pivot($pivot)->getCurrent();

        $editable = ($globalEditable && $catEditable) || $this->_user('id') == 26; // костыль для сеошника, убрать потом

        $class = [];

        if ($editable && !$mce->content) {
            $class[] = 'empty_editable';
        }

        $class[] = $this->pivotData('class');

        if ($parserCall = $this->pivotData('calls/parser')) {
            $content = $this->_call($parserCall)->ra([
                                                         'cat'     => $this->pivot->cat,
                                                         'content' => $mce->content,
                                                     ])->perform();
        } else {
            $content = $mce->content;
        }

        $v->assign([
                       'CLASS'   => implode(' ', $class),
                       'CONTENT' => $editable
                           ? $this->c('\std\ui\mce~:view|ss/components/mce/' . $pivot->id, [
                               'path'        => '>xhr:save|',
                               'data'        => [
                                   'pivot' => $pivotXPack,
                                   'mce'   => xpack_model($mce),
                               ],
                               'content'     => $mce->content ?? '',
                               'height'      => 200,
                               'inline'      => true,
                               'filemanager' => false,
                               'options'     => [

                               ],
                           ])
                           : $content,
                   ]);

        $this->css();

        $this->se('ss/components/mce/' . $pivot->id)->rebind(':reload', [
            'cat'   => pack_model($pivot->cat),
            'pivot' => pack_model($pivot),
        ]);

        return $v;
    }
}
