<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\DocumentType;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * DocumentType policy
 */
class DocumentTypePolicy
{
    public function canIndex(IdentityInterface $user, DocumentType $documentType)
    {
        if ($user->id == 1 || $user->getRole()->name == 'admin' || $user->permissionTo('read_document_type'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can add DocumentType
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\DocumentType $documentType
     * @return Result
     */
    public function canAdd(IdentityInterface $user, DocumentType $documentType)
    {
        if ($user->permissionTo('create_document_type'))
        {
            return new Result(true);
        }

        return new Result(false);
    }

    /**
     * Check if $user can edit DocumentType
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\DocumentType $documentType
     * @return
     */
    public function canEdit(IdentityInterface $user, DocumentType $documentType)
    {
        if (!$user->permissionTo('update_document_type'))
        {
            return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
        }

        return new Result(true);
    }

    /**
     * Check if $user can delete DocumentType
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\DocumentType $documentType
     * @return Result
     */
    public function canDelete(IdentityInterface $user, DocumentType $documentType)
    {
        if (!$user->permissionTo('delete_document_type'))
        {
            return new Result(
                false,
                __(POLICY_MESSAGE_ACTION_DENIED)
            );
        }

        return new Result(true);
    }

    /**
     * Check if $user can view DocumentType
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\DocumentType $documentType
     * @return bool
     */
    public function canView(IdentityInterface $user, DocumentType $documentType)
    {
    }
}
