import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { toast } from 'react-toastify';
import { useAuth } from '../contexts/AuthContext';
import {
  DocumentTextIcon,
  ClipboardDocumentIcon,
  CloudArrowDownIcon,
  ShareIcon,
  PencilIcon,
  ArrowLeftIcon,
  CheckIcon,
} from '@heroicons/react/24/outline';

interface GeneratedContent {
  type: 'resume' | 'coverLetter';
  content: string;
  formData: any;
}

const ResultsPage: React.FC = () => {
  const navigate = useNavigate();
  const { user } = useAuth();
  const [generatedContent, setGeneratedContent] = useState<GeneratedContent | null>(null);
  const [isEditing, setIsEditing] = useState(false);
  const [editedContent, setEditedContent] = useState('');
  const [copied, setCopied] = useState(false);

  useEffect(() => {
    const stored = localStorage.getItem('generatedContent');
    if (stored) {
      const content = JSON.parse(stored);
      setGeneratedContent(content);
      setEditedContent(content.content);
    } else {
      navigate('/create');
    }
  }, [navigate]);

  const handleCopy = async () => {
    try {
      await navigator.clipboard.writeText(editedContent);
      setCopied(true);
      toast.success('Content copied to clipboard!');
      setTimeout(() => setCopied(false), 2000);
    } catch (error) {
      toast.error('Failed to copy content');
    }
  };

  const handleDownload = async () => {
    if (user?.subscription_type !== 'pro') {
      toast.error('PDF download is available for Pro users only');
      return;
    }

    try {
      const response = await fetch('/api/export-pdf', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${localStorage.getItem('token')}`,
        },
        body: JSON.stringify({
          content: editedContent,
          type: generatedContent?.type,
        }),
      });

      if (response.ok) {
        const blob = await response.blob();
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `${generatedContent?.type === 'resume' ? 'resume' : 'cover-letter'}.pdf`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
        toast.success('PDF downloaded successfully!');
      } else {
        toast.error('Failed to download PDF');
      }
    } catch (error) {
      toast.error('Failed to download PDF');
    }
  };

  const handleShare = async () => {
    if (user?.subscription_type !== 'pro') {
      toast.error('Sharing is available for Pro users only');
      return;
    }

    try {
      const response = await fetch('/api/share', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${localStorage.getItem('token')}`,
        },
        body: JSON.stringify({
          content: editedContent,
          type: generatedContent?.type,
        }),
      });

      if (response.ok) {
        const { shareUrl } = await response.json();
        await navigator.clipboard.writeText(shareUrl);
        toast.success('Share link copied to clipboard!');
      } else {
        toast.error('Failed to create share link');
      }
    } catch (error) {
      toast.error('Failed to create share link');
    }
  };

  const handleSave = () => {
    setGeneratedContent(prev => prev ? {
      ...prev,
      content: editedContent
    } : null);
    setIsEditing(false);
    toast.success('Changes saved!');
  };

  if (!generatedContent) {
    return (
      <div className="min-h-screen bg-gray-50 flex items-center justify-center">
        <div className="text-center">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600 mx-auto mb-4"></div>
          <p className="text-gray-600">Loading your generated content...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-50 py-8">
      <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Header */}
        <div className="mb-8">
          <div className="flex items-center justify-between">
            <div className="flex items-center">
              <button
                onClick={() => navigate('/create')}
                className="btn-secondary flex items-center mr-4"
              >
                <ArrowLeftIcon className="h-4 w-4 mr-2" />
                Back to Form
              </button>
              <div>
                <h1 className="text-3xl font-bold text-gray-900">
                  Your {generatedContent.type === 'resume' ? 'Resume' : 'Cover Letter'}
                </h1>
                <p className="text-gray-600">
                  AI-generated content tailored to your target job
                </p>
              </div>
            </div>
            <div className="flex items-center space-x-2">
              {isEditing ? (
                <>
                  <button
                    onClick={() => {
                      setIsEditing(false);
                      setEditedContent(generatedContent.content);
                    }}
                    className="btn-secondary"
                  >
                    Cancel
                  </button>
                  <button
                    onClick={handleSave}
                    className="btn-primary flex items-center"
                  >
                    <CheckIcon className="h-4 w-4 mr-2" />
                    Save
                  </button>
                </>
              ) : (
                <button
                  onClick={() => setIsEditing(true)}
                  className="btn-secondary flex items-center"
                >
                  <PencilIcon className="h-4 w-4 mr-2" />
                  Edit
                </button>
              )}
            </div>
          </div>
        </div>

        {/* Action Buttons */}
        <div className="card mb-6">
          <div className="flex flex-wrap gap-4">
            <button
              onClick={handleCopy}
              className="btn-secondary flex items-center"
            >
              {copied ? (
                <CheckIcon className="h-4 w-4 mr-2" />
              ) : (
                <ClipboardDocumentIcon className="h-4 w-4 mr-2" />
              )}
              {copied ? 'Copied!' : 'Copy'}
            </button>
            
            <button
              onClick={handleDownload}
              className={`flex items-center ${
                user?.subscription_type === 'pro'
                  ? 'btn-primary'
                  : 'btn-secondary opacity-50 cursor-not-allowed'
              }`}
              disabled={user?.subscription_type !== 'pro'}
            >
              <CloudArrowDownIcon className="h-4 w-4 mr-2" />
              Download PDF
              {user?.subscription_type !== 'pro' && (
                <span className="ml-2 text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">
                  Pro Only
                </span>
              )}
            </button>
            
            <button
              onClick={handleShare}
              className={`flex items-center ${
                user?.subscription_type === 'pro'
                  ? 'btn-primary'
                  : 'btn-secondary opacity-50 cursor-not-allowed'
              }`}
              disabled={user?.subscription_type !== 'pro'}
            >
              <ShareIcon className="h-4 w-4 mr-2" />
              Share
              {user?.subscription_type !== 'pro' && (
                <span className="ml-2 text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">
                  Pro Only
                </span>
              )}
            </button>
          </div>
        </div>

        {/* Content Display */}
        <div className="card">
          <div className="flex items-center mb-6">
            <DocumentTextIcon className="h-6 w-6 text-primary-600 mr-3" />
            <h2 className="text-xl font-semibold text-gray-900">
              {generatedContent.type === 'resume' ? 'Resume' : 'Cover Letter'} Content
            </h2>
          </div>
          
          {isEditing ? (
            <textarea
              className="w-full h-96 p-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent font-mono text-sm"
              value={editedContent}
              onChange={(e) => setEditedContent(e.target.value)}
              placeholder="Edit your content here..."
            />
          ) : (
            <div className="bg-white border border-gray-200 rounded-lg p-6">
              <div className="prose max-w-none">
                <pre className="whitespace-pre-wrap font-mono text-sm text-gray-900 leading-relaxed">
                  {editedContent}
                </pre>
              </div>
            </div>
          )}
        </div>

        {/* Pro Upgrade CTA for Free Users */}
        {user?.subscription_type === 'free' && (
          <div className="card bg-gradient-to-r from-primary-50 to-blue-50 border-primary-200">
            <div className="text-center">
              <h3 className="text-lg font-semibold text-gray-900 mb-2">
                Unlock Premium Features
              </h3>
              <p className="text-gray-600 mb-4">
                Upgrade to Pro to download PDFs, share your documents, and get unlimited generations.
              </p>
              <button
                onClick={() => navigate('/register')}
                className="btn-primary"
              >
                Upgrade to Pro
              </button>
            </div>
          </div>
        )}
      </div>
    </div>
  );
};

export default ResultsPage; 