import { WebView } from "react-native-webview";

const SnapWebView = ({
  snapToken,
  onSuccess,
}: {
  snapToken: string;
  onSuccess: () => void;
}) => {
  const snapUrl = `https://app.sandbox.midtrans.com/snap/v2/vtweb/${snapToken}?snap_redirect=true`;

  return (
    <WebView
      source={{ uri: snapUrl }}
      onNavigationStateChange={(navState) => {
        const url = navState.url;

        console.log(url);

        if (url.includes("api/midtrans/finish")) {
          onSuccess();
        }
      }}
    />
  );
};

export default SnapWebView;
