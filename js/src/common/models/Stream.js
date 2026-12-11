import Model from 'flarum/common/Model';

export default class Stream extends Model {
  provider = Model.attribute('provider');
  status = Model.attribute('status');
  title = Model.attribute('title');
  channelUrl = Model.attribute('channelUrl');
  embedUrl = Model.attribute('embedUrl');
  externalId = Model.attribute('externalId');
  viewerCount = Model.attribute('viewerCount');
  discussionId = Model.attribute('discussionId');
  startedAt = Model.attribute('startedAt', Model.transformDate);
  canEdit = Model.attribute('canEdit');
  user = Model.hasOne('user');

  isLive() {
    return this.status() === 'live';
  }
}
