<?php
namespace App\Models;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        foreach (['created' => 'CREATE', 'updated' => 'UPDATE', 'deleted' => 'DELETE'] as $event => $action) {
            static::$event(function ($m) use ($action) {
                if (! Auth::check()) return;
                $verb = ['CREATE' => 'Menambah', 'UPDATE' => 'Mengubah', 'DELETE' => 'Menghapus'][$action];
                $name = $m instanceof Enrollment ? $m->participant?->name.' - '.$m->course?->name : $m->name;
                AuditLog::record($action, class_basename($m), "$verb ".class_basename($m)." $name", $m->id);
            });
        }
    }
}
