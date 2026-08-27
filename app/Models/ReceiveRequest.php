<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceiveRequest extends Model {
  /**
   * The table associated with the model.
   *
   * @var string
   */
  protected $table = 'receive_requests';

  /**
   * The primary key for the model.
   *
   * @var string
   */
  protected $primaryKey = 'id';

  /**
   * Indicates if the IDs are auto-incrementing.
   *
   * @var bool
   */
  public $incrementing = true;

  /**
   * The "type" of the primary key ID.
   *
   * @var string
   */
  protected $keyType = 'int';

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'employee_name',
    'item_name',
    'quantity',
    'status',
    'department_head',
    'company_name',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array<string, string>
   */
  protected $casts = [
    'quantity' => 'integer',
  ];
}
