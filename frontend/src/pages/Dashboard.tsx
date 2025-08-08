import React from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';
import {
  DocumentTextIcon,
  UserIcon,
  SparklesIcon,
  PlusIcon,
  ArrowRightIcon,
  CheckIcon,
} from '@heroicons/react/24/outline';

const Dashboard: React.FC = () => {
  const { user, logout } = useAuth();

  if (!user) {
    return (
      <div className="min-h-screen bg-gray-50 flex items-center justify-center">
        <div className="text-center">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600 mx-auto mb-4"></div>
          <p className="text-gray-600">Loading...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Navigation */}
      <nav className="bg-white shadow-sm border-b border-gray-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center h-16">
            <div className="flex items-center">
              <SparklesIcon className="h-8 w-8 text-primary-600" />
              <span className="ml-2 text-xl font-bold text-gray-900">ResumeAI</span>
            </div>
            <div className="flex items-center space-x-4">
              <span className="text-sm text-gray-600">
                Welcome, {user.name}
              </span>
              <button
                onClick={logout}
                className="btn-secondary"
              >
                Sign Out
              </button>
            </div>
          </div>
        </div>
      </nav>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {/* Welcome Section */}
        <div className="mb-8">
          <h1 className="text-3xl font-bold text-gray-900 mb-2">
            Welcome back, {user.name}!
          </h1>
          <p className="text-gray-600">
            Ready to create your next professional resume or cover letter?
          </p>
        </div>

        {/* Quick Actions */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
          <Link
            to="/create"
            className="card hover:shadow-md transition-shadow duration-200 group"
          >
            <div className="flex items-center">
              <div className="flex-shrink-0">
                <PlusIcon className="h-8 w-8 text-primary-600" />
              </div>
              <div className="ml-4">
                <h3 className="text-lg font-semibold text-gray-900 group-hover:text-primary-600">
                  Create New Resume
                </h3>
                <p className="text-gray-600">
                  Generate a professional resume tailored to your target job
                </p>
              </div>
              <ArrowRightIcon className="h-5 w-5 text-gray-400 ml-auto group-hover:text-primary-600" />
            </div>
          </Link>

          <Link
            to="/create"
            className="card hover:shadow-md transition-shadow duration-200 group"
          >
            <div className="flex items-center">
              <div className="flex-shrink-0">
                <DocumentTextIcon className="h-8 w-8 text-primary-600" />
              </div>
              <div className="ml-4">
                <h3 className="text-lg font-semibold text-gray-900 group-hover:text-primary-600">
                  Create Cover Letter
                </h3>
                <p className="text-gray-600">
                  Write a compelling cover letter for your job application
                </p>
              </div>
              <ArrowRightIcon className="h-5 w-5 text-gray-400 ml-auto group-hover:text-primary-600" />
            </div>
          </Link>

          <div className="card">
            <div className="flex items-center">
              <div className="flex-shrink-0">
                <UserIcon className="h-8 w-8 text-primary-600" />
              </div>
              <div className="ml-4">
                <h3 className="text-lg font-semibold text-gray-900">
                  Account Settings
                </h3>
                <p className="text-gray-600">
                  Manage your profile and subscription
                </p>
              </div>
            </div>
          </div>
        </div>

        {/* Account Information */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <div className="card">
            <h2 className="text-xl font-semibold text-gray-900 mb-4">Account Information</h2>
            <div className="space-y-4">
              <div>
                <label className="block text-sm font-medium text-gray-700">Name</label>
                <p className="mt-1 text-sm text-gray-900">{user.name}</p>
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700">Email</label>
                <p className="mt-1 text-sm text-gray-900">{user.email}</p>
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700">Subscription</label>
                <div className="mt-1 flex items-center">
                  <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    user.subscription_type === 'pro' 
                      ? 'bg-green-100 text-green-800' 
                      : 'bg-gray-100 text-gray-800'
                  }`}>
                    {user.subscription_type === 'pro' ? 'Pro' : 'Free'}
                  </span>
                  {user.subscription_type === 'free' && (
                    <Link
                      to="/register"
                      className="ml-2 text-sm text-primary-600 hover:text-primary-500"
                    >
                      Upgrade to Pro
                    </Link>
                  )}
                </div>
              </div>
            </div>
          </div>

          <div className="card">
            <h2 className="text-xl font-semibold text-gray-900 mb-4">Subscription Benefits</h2>
            <div className="space-y-3">
              {user.subscription_type === 'pro' ? (
                <>
                  <div className="flex items-center">
                    <CheckIcon className="h-5 w-5 text-green-500 mr-3" />
                    <span className="text-sm text-gray-900">Unlimited resume generations</span>
                  </div>
                  <div className="flex items-center">
                    <CheckIcon className="h-5 w-5 text-green-500 mr-3" />
                    <span className="text-sm text-gray-900">Unlimited cover letter generations</span>
                  </div>
                  <div className="flex items-center">
                    <CheckIcon className="h-5 w-5 text-green-500 mr-3" />
                    <span className="text-sm text-gray-900">PDF download</span>
                  </div>
                  <div className="flex items-center">
                    <CheckIcon className="h-5 w-5 text-green-500 mr-3" />
                    <span className="text-sm text-gray-900">Share documents</span>
                  </div>
                  <div className="flex items-center">
                    <CheckIcon className="h-5 w-5 text-green-500 mr-3" />
                    <span className="text-sm text-gray-900">Premium templates</span>
                  </div>
                  <div className="flex items-center">
                    <CheckIcon className="h-5 w-5 text-green-500 mr-3" />
                    <span className="text-sm text-gray-900">Priority support</span>
                  </div>
                </>
              ) : (
                <>
                  <div className="flex items-center">
                    <CheckIcon className="h-5 w-5 text-green-500 mr-3" />
                    <span className="text-sm text-gray-900">3 resume generations per month</span>
                  </div>
                  <div className="flex items-center">
                    <CheckIcon className="h-5 w-5 text-green-500 mr-3" />
                    <span className="text-sm text-gray-900">3 cover letter generations per month</span>
                  </div>
                  <div className="flex items-center">
                    <CheckIcon className="h-5 w-5 text-green-500 mr-3" />
                    <span className="text-sm text-gray-900">Basic templates</span>
                  </div>
                  <div className="flex items-center">
                    <CheckIcon className="h-5 w-5 text-green-500 mr-3" />
                    <span className="text-sm text-gray-900">Email support</span>
                  </div>
                  <div className="mt-4 p-4 bg-primary-50 rounded-lg">
                    <h3 className="text-sm font-medium text-primary-900 mb-2">
                      Upgrade to Pro for more features
                    </h3>
                    <p className="text-sm text-primary-700 mb-3">
                      Get unlimited generations, PDF downloads, and premium templates.
                    </p>
                    <Link
                      to="/register"
                      className="btn-primary text-sm"
                    >
                      Upgrade Now
                    </Link>
                  </div>
                </>
              )}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default Dashboard; 