import JobPostPlugin from './JobPost/jobpost-plugin.plugin';

// Register your plugin via the existing PluginManager
const PluginManager = window.PluginManager;

PluginManager.register('JobPostPlugin', JobPostPlugin, '[data-example-plugin]');
