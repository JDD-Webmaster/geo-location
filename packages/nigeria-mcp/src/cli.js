#!/usr/bin/env node
import { startStdioServer } from './server.js';

await startStdioServer(process.stdin, process.stdout);
