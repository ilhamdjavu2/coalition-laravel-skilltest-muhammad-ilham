<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $project_id
 * @property string $code
 * @property string $name
 * @property string $description
 * @property boolean $is_active
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class MProject extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'm_project';

    /**
     * The primary key for the model.
     * 
     * @var string
     */
    protected $primaryKey = 'project_id';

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
    protected $fillable = ['code', 'name', 'description', 'is_active', 'created_at', 'updated_at', 'deleted_at'];
	
	public function customAttributeLabels()
    {
        return [
			[
				'name'=> [
					'action' => 'Action',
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
					'code' => 'Project Code',
				],
				'class'=>'freetext'
			],
			[
				'name'=> [
					'name' => 'Project Name',
				],
				'class'=>'freetext'
			],
			[
				'name'=> [
					'description' => 'Project Description',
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
}
