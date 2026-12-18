<?php

namespace Custom\Browse\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;

// Include the unzip function here
function unzip($zipFilePath, $extractTo)
{
    $zip = new \ZipArchive;
    if ($zip->open($zipFilePath) === TRUE) {
        $zip->extractTo($extractTo);
        $zip->close();
        return true;
    } else {
        return false;
    }
}

class Upload extends Action
{
    protected $_filesystem;

    public function __construct(Context $context, Filesystem $filesystem)
    {
        parent::__construct($context);
        $this->_filesystem = $filesystem;
    }

    public function execute()
    {
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        
        try {
            $mediaDirectory = $this->_filesystem->getDirectoryWrite(DirectoryList::VAR_DIR);
            $path = $mediaDirectory->getAbsolutePath('import/images');
            
            $uploader = $this->_objectManager->create(
                'Magento\MediaStorage\Model\File\Uploader',
                ['fileId' => 'zip_file']
            );
            $uploader->setAllowedExtensions(['zip']);
            $uploader->setAllowRenameFiles(true);
            $result = $uploader->save($path);
            
            if ($result) {
                $zipFilePath = $path . '/' . $uploader->getUploadedFileName();
                $extractTo = $path;
                unzip($zipFilePath, $extractTo);
                $this->messageManager->addSuccessMessage(__('ZIP file uploaded and unzipped successfully.'));
            } else {
                $this->messageManager->addErrorMessage(__('Failed to upload ZIP file.'));
            }
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        $resultRedirect->setPath('*/*/');
        return $resultRedirect;
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Custom_Browse::upload');
    }
}
