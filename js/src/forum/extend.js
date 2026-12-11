import Extend from 'flarum/common/extenders';
import User from 'flarum/common/models/User';
import Stream from '../common/models/Stream';
import StreamPage from './components/StreamPage';
import LiveDirectoryPage from './components/LiveDirectoryPage';

export default [
  // So app.store.createRecord('onair-streams') works.
  new Extend.Store().add('onair-streams', Stream),

  // The core User model's OnAir state.
  new Extend.Model(User).attribute('isLive').hasOne('liveStream'),

  new Extend.Routes().add('ernestdefoe-onair.index', '/onair', LiveDirectoryPage).add('ernestdefoe-onair.stream', '/onair/:id', StreamPage),
];
