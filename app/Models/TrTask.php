<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property integer $task_id
 * @property integer $project_id
 * @property string $task_name
 * @property integer $priority
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class TrTask extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'tr_task';

    /**
     * The primary key for the model.
     * 
     * @var string
     */
    protected $primaryKey = 'task_id';

    /**
     * Indicates if the IDs are auto-incrementing.
     * 
     * @var bool
     */
	public $timestamps = false; 
    public $incrementing = true;

    /**
     * @var array
     */
    protected $fillable = ['project_id', 'task_name', 'priority', 'is_active', 'created_at', 'updated_at', 'deleted_at'];
	
	public function customAttributeLabels()
    {
        return [
			[
				'name'=> [
					'description' => 'Priority',
				],
				'class'=>'nofilter'
			],
			[
				'name'=> [
					'no' => 'No',
				],
				'class'=>'nofilter'
			],
			[
				'name'=> [
					'action' => 'Action',
				],
				'class'=>'nofilter'
			],
			[
				'name'=> [
					'project_id' => 'Project Name',
				],
				'class'=>'nofilter'
			],
			[
				'name'=> [
					'task_name' => 'Task Name',
				],
				'class'=>'freetext'
			],
			[
				'name'=> [
					'created_at' => 'Created At',
				],
				'class'=>'nofilter'
			],
			[
				'name'=> [
					'updated_at' => 'Updated At',
				],
				'class'=>'nofilter'
			]
		];
	}
	
	public function project(): HasOne
    {
        return $this->hasOne(MProject::class, 'project_id', 'project_id');
    }
	
	public function lastorder($project_id)
    {
        $model = TrTask::whereRaw('project_id = :param1 AND is_active =:param2', [':param1'=>$project_id, ':param2'=>1])
                ->orderBy('priority','DESC')
				->first();
		if(!empty($model)){
			$last_order = $model->priority + 1;
		}else{
			$last_order = 1;
		}
		
		return $last_order;
    }
}
