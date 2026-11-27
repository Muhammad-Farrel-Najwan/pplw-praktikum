<?php

namespace App\Enums;

enum RefundTrigger: string
{
    case UserCancellation = 'user_cancellation';
    case OwnerCancellation = 'owner_cancellation';
    case FieldDeactivated = 'field_deactivated';
    case AdminSuspension = 'admin_suspension';
    case DpUnpaid = 'dp_unpaid';
    case LatePayment = 'late_payment';

    public function label(): string
    {
        return match ($this) {
            self::UserCancellation => 'Pembatalan Pengguna',
            self::OwnerCancellation => 'Pembatalan Pemilik',
            self::FieldDeactivated => 'Lapangan Dinonaktifkan',
            self::AdminSuspension => 'Suspend Admin',
            self::DpUnpaid => 'DP Tidak Dilunasi',
            self::LatePayment => 'Pembayaran Terlambat',
        };
    }
}
