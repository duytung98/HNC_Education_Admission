const {
    override,
    useBabelRc
} = require("customize-cra");

module.exports = {
    webpack: override(
        // eslint-disable-next-line react-hooks/rules-of-hooks
        useBabelRc()
    ),
    devServer: (configFunction) => (proxy, allowedHost) => {
        const config = configFunction(proxy, allowedHost);
        config.allowedHosts = "all";
        return config;
    },
};

//cấu hình webpack ghi đè babel sử dụng file .babelrc để biên dịch code jsx